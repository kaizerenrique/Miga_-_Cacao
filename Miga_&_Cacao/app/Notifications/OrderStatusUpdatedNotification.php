<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly ?string $previousStatus = null,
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

        return (new MailMessage)
            ->subject("Tu pedido {$order->number} está {$this->statusPhrase()} — Miga & Cacao")
            ->view('emails.orders.status-updated', [
                'order' => $order,
                'previousStatus' => $this->previousStatus,
                'statusLabel' => $order->statusLabel(),
                'previousStatusLabel' => $this->previousStatus
                    ? (Order::STATUSES[$this->previousStatus] ?? $this->previousStatus)
                    : null,
            ]);
    }

    private function statusPhrase(): string
    {
        return match ($this->order->status) {
            Order::STATUS_PAYMENT_REVIEW => 'en revisión de pago',
            Order::STATUS_PAYMENT_REJECTED => 'con pago rechazado',
            Order::STATUS_PAID => 'pagado',
            Order::STATUS_PREPARING => 'en preparación',
            Order::STATUS_READY => 'listo para retirar',
            Order::STATUS_SHIPPED => 'en camino',
            Order::STATUS_DELIVERED => 'entregado',
            Order::STATUS_CANCELLED => 'cancelado',
            default => 'pendiente',
        };
    }
}
