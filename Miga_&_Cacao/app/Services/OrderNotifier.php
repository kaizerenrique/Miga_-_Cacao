<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderPayment;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderPaymentReviewedNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Throwable;

class OrderNotifier
{
    public function orderPlaced(Order $order): void
    {
        $this->send($order->customer_email, new OrderPlacedNotification($order));

        $adminEmail = config('orders.notifications.admin_email');

        if (filled($adminEmail) && $adminEmail !== $order->customer_email) {
            $this->send($adminEmail, new NewOrderNotification($order));
        }
    }

    public function statusUpdated(Order $order, ?string $previousStatus = null): void
    {
        $this->send($order->customer_email, new OrderStatusUpdatedNotification($order, $previousStatus));
    }

    public function paymentReviewed(Order $order, OrderPayment $payment): void
    {
        $approved = $payment->status === OrderPayment::STATUS_APPROVED;

        $this->send($order->customer_email, new OrderPaymentReviewedNotification($order, $payment, $approved));
    }

    private function send(?string $email, Notification $notification): void
    {
        if (blank($email)) {
            return;
        }

        try {
            NotificationFacade::route('mail', $email)->notify($notification);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
