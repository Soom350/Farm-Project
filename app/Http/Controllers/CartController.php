<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function show(): View
    {
        return view('cart.show', [
            'totals' => $this->cart->totals(),
            'pageSlug' => 'cart',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $action = (string) $request->input('action');
        $sku = (string) $request->input('sku', '');
        $qty = (int) $request->input('qty', 0);

        match ($action) {
            'add' => $this->cart->add($sku, max(1, $qty)),
            'update' => $this->cart->update($sku, $qty),
            'remove' => $this->cart->update($sku, 0),
            'clear' => $this->cart->clear(),
            default => null,
        };

        return redirect()->route('cart');
    }

    public function sync(Request $request): JsonResponse
    {
        $items = $request->input('items', []);
        if (! is_array($items)) {
            $items = [];
        }

        $errors = $this->cart->syncFromClient($items);
        $totals = $this->cart->totals();

        return response()->json([
            'ok' => $errors === [],
            'errors' => $errors,
            'qty_total' => $totals['qty_total'],
            'subtotal' => $totals['subtotal'],
            'currency' => session('currency', 'USD'),
        ]);
    }
}
