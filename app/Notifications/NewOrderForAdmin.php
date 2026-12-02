<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\AuthMail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderForAdmin extends Notification
{
    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return AuthMail::withLocale($notifiable, function () use ($notifiable) {
            return AuthMail::html($notifiable, 'admin.mail.new_order_subject', 'admin.mail.new_order_intro',
                'admin.mail.open_order', route('admin.orders.show', order_url_token($this->order->order_ref)), [], [
                    'ref' => $this->order->order_ref,
                    'total' => money($this->order->total, $this->order->currency),
                    'status' => order_status_label($this->order->status),
                ]);
        });
    }
}
