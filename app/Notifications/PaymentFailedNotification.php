<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Payments\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Payment $payment,
        public readonly string $reason,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->payment->order;
        return (new MailMessage)
            ->subject("WeRush Payment Failed: Order #{$order->order_number}")
            ->line("We were unable to process your payment of ₹{$this->payment->amount} for Order #{$order->order_number}.")
            ->line("Failure Reason: {$this->reason}")
            ->action('Retry Payment', route('shop.orders.show', $order->id))
            ->line('Please retry the checkout using a different payment option.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'order_id'   => $this->payment->order_id,
            'reason'     => $this->reason,
            'message'    => "Payment failed for Order #{$this->payment->order->order_number}",
        ];
    }
}
