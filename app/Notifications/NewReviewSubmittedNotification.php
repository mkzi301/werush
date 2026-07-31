<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Reviews\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewReviewSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Review $review,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Customer Review Pending Moderation')
            ->line("Customer '{$this->review->user->name}' has submitted a new review for '{$this->review->product->name}'.")
            ->line("Rating: {$this->review->rating} / 5 Stars")
            ->line("Title: {$this->review->title}")
            ->action('Review in Moderation Panel', route('admin.reviews.index'))
            ->line('Thank you for ensuring WeRush content quality.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'review_id'    => $this->review->id,
            'product_name' => $this->review->product->name,
            'user_name'    => $this->review->user->name,
            'rating'       => $this->review->rating,
        ];
    }
}
