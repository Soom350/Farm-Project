<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\NewOrderForAdmin;
use App\Notifications\OrderStatusNotification;
use App\Support\AuthMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderFulfillmentService
{
    public function reserveStock(Order $order): void
    {
        if ($order->stock_decremented_at) {
            return;
        }

        $order->loadMissing('items');

        foreach ($order->items as $item) {
            $product = Product::query()->where('sku', $item->sku)->lockForUpdate()->first();
            if (! $product || ! $product->isPurchasable()) {
                throw new InsufficientStockException($item->sku);
            }
            if ($product->availability === 'in_stock') {
                $available = (int) $product->stock_qty;
                if ($available < (int) $item->qty) {
                    throw new InsufficientStockException($product->sku);
                }
                $next = $available - (int) $item->qty;
                $product->stock_qty = $next;
                if ($next <= 0) {
                    $product->availability = 'out_of_stock';
                }
                $product->save();
            }
        }

        $order->stock_decremented_at = now();
        $order->save();
    }

    public function releaseStock(Order $order): void
    {
        if (! $order->stock_decremented_at) {
            return;
        }

        $order->loadMissing('items');

        foreach ($order->items as $item) {
            $product = Product::query()->where('sku', $item->sku)->lockForUpdate()->first();
            if (! $product) {
                continue;
            }
            if (in_array($product->availability, ['in_stock', 'out_of_stock'], true)) {
                $product->stock_qty = (int) $product->stock_qty + (int) $item->qty;
                if ($product->stock_qty > 0 && $product->availability === 'out_of_stock') {
                    $product->availability = 'in_stock';
                }
                $product->save();
            }
        }

        $order->stock_decremented_at = null;
        $order->save();
    }

    public function assertCartStock(array $cartItems): void
    {
        foreach ($cartItems as $item) {
            $sku = (string) ($item['product']['sku'] ?? $item['sku'] ?? '');
            $qty = (int) ($item['qty'] ?? 0);
            $product = Product::query()->where('sku', $sku)->lockForUpdate()->first();
            if (! $product || ! $product->isPurchasable() || $qty <= 0) {
                throw new InsufficientStockException($sku);
            }
            if ($product->availability === 'in_stock' && (int) $product->stock_qty < $qty) {
                throw new InsufficientStockException($sku);
            }
        }
    }

    public function markPaid(Order $order, ?string $sessionId = null, ?string $paymentIntentId = null): bool
    {
        $settled = DB::transaction(function () use ($order, $sessionId, $paymentIntentId) {
            $fresh = Order::query()->lockForUpdate()->find($order->id);
            if (! $fresh) {
                return null;
            }

            // A closed order has released its stock. A delayed payment event
            // must not revive it and create an oversell.
            if (in_array($fresh->status, ['cancelled', 'refunded'], true)) {
                Log::warning('order.payment_received_after_closure', [
                    'order_ref' => $fresh->order_ref,
                    'status' => $fresh->status,
                ]);

                return null;
            }

            if ($sessionId) {
                $fresh->stripe_checkout_session_id = $sessionId;
            }
            if ($paymentIntentId) {
                $fresh->stripe_payment_intent_id = $paymentIntentId;
            }
            if (! in_array($fresh->status, ['paid', 'shipped', 'delivered'], true)) {
                $fresh->status = 'paid';
            }
            $fresh->save();

            return $fresh;
        });

        if (! $settled) {
            return false;
        }

        $this->notify($settled, 'paid', 'paid_mail_sent_at');
        $this->notifyAdmin($settled);

        return true;
    }

    public function markPaymentFailed(Order $order): void
    {
        if (in_array($order->status, ['paid', 'shipped', 'delivered', 'cancelled', 'refunded'], true)) {
            return;
        }

        $order->status = 'payment_failed';
        $order->save();
        $this->notify($order, 'payment_failed', 'failed_mail_sent_at');
    }

    public function markCancelled(Order $order, string $status = 'cancelled'): void
    {
        if (in_array($order->status, ['cancelled', 'refunded'], true)) {
            return;
        }

        DB::transaction(function () use ($order, $status) {
            $fresh = Order::query()->lockForUpdate()->find($order->id);
            if (! $fresh || in_array($fresh->status, ['cancelled', 'refunded'], true)) {
                return;
            }
            // A checkout expiry cannot cancel an already settled order. A
            // refund after shipment does not mean the physical stock returned.
            if ($status === 'cancelled' && in_array($fresh->status, ['paid', 'shipped', 'delivered'], true)) {
                return;
            }
            if (! ($status === 'refunded' && in_array($fresh->status, ['shipped', 'delivered'], true))) {
                $this->releaseStock($fresh);
            }
            $fresh->status = $status;
            $fresh->save();
        });
    }

    public function applyAdminStatus(Order $order, string $status): void
    {
        $previous = $order->status;
        if ($previous === $status) {
            return;
        }

        DB::transaction(function () use ($order, $status, $previous) {
            $fresh = Order::query()->lockForUpdate()->find($order->id);
            if (! $fresh) {
                return;
            }

            $closing = in_array($status, ['cancelled', 'refunded'], true);
            $wasClosed = in_array($previous, ['cancelled', 'refunded'], true);

            if ($closing && ! $wasClosed) {
                if (! in_array($fresh->status, ['shipped', 'delivered'], true)) {
                    $this->releaseStock($fresh);
                }
            } elseif (! $closing && $wasClosed) {
                $this->reserveStock($fresh);
            }

            $fresh->status = $status;
            $fresh->save();
            $order->refresh();
        });

        $order->refresh();

        if ($status === 'paid') {
            $this->notify($order, 'paid', 'paid_mail_sent_at');
            $this->notifyAdmin($order);
        }
        if ($status === 'shipped') {
            $this->notify($order, 'shipped', 'shipped_mail_sent_at');
        }
    }

    public function notifyPlaced(Order $order): void
    {
        $this->notify($order, 'placed', 'placed_mail_sent_at');
        $this->notifyAdmin($order);
    }

    private function notifyAdmin(Order $order): void
    {
        $admin = User::where('is_admin', true)->where('email', config('checkout.order_admin_email'))->first();
        if (! $admin) {
            return;
        }

        $claimed = Order::whereKey($order->id)->whereNull('admin_order_mail_sent_at')
            ->update(['admin_order_mail_sent_at' => now()]);
        if ($claimed && ! AuthMail::attempt(fn () => $admin->notify(new NewOrderForAdmin($order)))) {
            Order::whereKey($order->id)->update(['admin_order_mail_sent_at' => null]);
        }
    }

    private function notify(Order $order, string $kind, string $sentAtColumn): void
    {
        if ($order->{$sentAtColumn}) {
            return;
        }

        $user = $order->user;
        if (! $user) {
            return;
        }

        $sent = AuthMail::attempt(fn () => $user->notify(new OrderStatusNotification($order, $kind)));
        if ($sent) {
            $order->{$sentAtColumn} = now();
            $order->save();
        }
    }
}
