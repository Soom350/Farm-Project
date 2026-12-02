<?php

namespace App\Notifications;

use App\Models\Order;
use App\Services\DocumentService;
use App\Support\AuthMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class OrderStatusNotification extends Notification
{
    public function __construct(
        public Order $order,
        public string $kind,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->order->loadMissing('items');
        $ref = $this->order->order_ref;
        $total = money((float) $this->order->total, $this->order->currency);
        $status = order_status_label($this->order->status);
        $url = route('account.order', order_url_token($ref));

        [$subject, $intro, $lines] = match ($this->kind) {
            'paid' => [
                'site.checkout.mail.paid_subject',
                'site.checkout.mail.paid_intro',
                ['site.checkout.mail.paid_receipt'],
            ],
            'shipped' => [
                'site.checkout.mail.shipped_subject',
                'site.checkout.mail.shipped_intro',
                [],
            ],
            'payment_failed' => [
                'site.checkout.mail.failed_subject',
                'site.checkout.mail.failed_intro',
                [],
            ],
            default => [
                'site.checkout.mail.placed_subject',
                'site.checkout.mail.placed_intro',
                [],
            ],
        };

        $replace = ['ref' => $ref, 'total' => $total, 'status' => $status];

        $message = AuthMail::html(
            $notifiable,
            $subject,
            $intro,
            'site.checkout.mail.view_order',
            $url,
            $lines,
            $replace,
        );

        if ($this->kind === 'paid') {
            $this->attachReceipt($message);
        }

        return $message;
    }

    private function attachReceipt(MailMessage $message): void
    {
        try {
            $doc = app(DocumentService::class)->generate($this->order, 'receipt');
            $path = Storage::disk('local')->path($doc->file_path);
            if (is_file($path)) {
                $message->attach($path, [
                    'as' => 'recu-'.$this->order->order_ref.'.pdf',
                    'mime' => 'application/pdf',
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
