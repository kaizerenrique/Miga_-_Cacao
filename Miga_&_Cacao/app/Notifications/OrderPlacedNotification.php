<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order->loadMissing(['items', 'payments']);

        return (new MailMessage)
            ->subject("Recibimos tu pedido {$order->number} — Miga & Cacao")
            ->view('emails.orders.placed', [
                'order' => $order,
                'payment' => $order->payments->first(),
            ]);
    }
}
