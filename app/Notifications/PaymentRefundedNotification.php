<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Payments\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentRefundedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Payment $payment,
        public readonly ?string $reason = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->payment->order;
        return (new MailMessage)
            ->subject("WeRush Refund Processed: Order #{$order->order_number}")
            ->line("We have processed a refund of ₹{$this->payment->amount} for Order #{$order->order_number}.")
            ->when($this->reason, function (MailMessage $mail) {
                return $mail->line("Refund Reason: {$this->reason}");
            })
            ->line("Refund reference waybill ID: {$this->payment->provider_payment_id}")
            ->line("Please note it may take 5-7 business days for the amount to reflect in your account.");
    }

    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'order_id'   => $this->payment->order_id,
            'amount'     => $this->payment->amount,
            'reason'     => $this->reason,
            'message'    => "Refund processed for Order #{$this->payment->order->order_number}",
        ];
    }
}
