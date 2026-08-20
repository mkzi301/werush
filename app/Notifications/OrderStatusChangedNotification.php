<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Orders\Models\Order;
use App\Enums\OrderStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Order $order,
        public readonly OrderStatus $status,
        public readonly ?string $notes = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("WeRush Order Update: #{$this->order->order_number}")
            ->view('emails.order-status-changed', [
                'name'   => $notifiable->name,
                'order'  => $this->order,
                'status' => $this->status,
                'notes'  => $this->notes,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id'     => $this->order->id,
            'order_number' => $this->order->order_number,
            'status'       => $this->status->value,
            'notes'        => $this->notes,
        ];
    }
}
