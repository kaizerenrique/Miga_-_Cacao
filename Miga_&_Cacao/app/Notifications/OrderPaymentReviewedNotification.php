<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPaymentReviewedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly OrderPayment $payment,
        private readonly bool $approved,
    ) {}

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

        $subject = $this->approved
            ? "Pago confirmado para tu pedido {$order->number} — Miga & Cacao"
            : "Necesitamos revisar el pago de tu pedido {$order->number} — Miga & Cacao";

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.orders.payment-reviewed', [
                'order' => $order,
                'payment' => $this->payment,
                'approved' => $this->approved,
            ]);
    }
}
