<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Payments\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSuccessfulNotification extends Notification implements ShouldQueue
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
            ->subject("WeRush Payment Confirmed: Order #{$order->order_number}")
            ->line("We have successfully received your payment of ₹{$this->payment->amount} for Order #{$order->order_number}.")
            ->line("Transaction Reference: {$this->payment->transaction_reference}")
            ->line("Invoice Reference: " . ($order->invoice_number ?? 'Generated'))
            ->action('View Invoice Details', route('shop.orders.show', $order->id))
            ->line('Thank you for choosing WeRush Luxury Fragrance House.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id'            => $this->payment->id,
            'order_id'              => $this->payment->order_id,
            'transaction_reference' => $this->payment->transaction_reference,
            'amount'                => $this->payment->amount,
            'message'               => "Payment confirmed for Order #{$this->payment->order->order_number}",
        ];
    }
}
