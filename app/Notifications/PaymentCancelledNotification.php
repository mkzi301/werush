<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Payments\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentCancelledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Payment $payment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->payment->order;
        return (new MailMessage)
            ->subject("WeRush Checkout Session Cancelled: Order #{$order->order_number}")
            ->line("The payment checkout session for Order #{$order->order_number} has been cancelled.")
            ->action('Retry Order Checkout', route('shop.orders.show', $order->id))
            ->line('Let us know if you need assistance during checkout.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'order_id'   => $this->payment->order_id,
            'message'    => "Checkout session cancelled for Order #{$this->payment->order->order_number}",
        ];
    }
}
