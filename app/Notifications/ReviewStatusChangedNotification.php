<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Reviews\Models\Review;
use App\Enums\ReviewStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewStatusChangedNotification extends Notification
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
        $mail = (new MailMessage);

        if ($this->review->status === ReviewStatus::Approved) {
            $mail->subject('Your WeRush Review is Now Live!')
                ->line("Thank you for sharing your experience with '{$this->review->product->name}'. Your review has been approved and is now live on our storefront.")
                ->action('View Fragrance Page', route('shop.products.show', $this->review->product->slug));
        } else {
            $mail->subject('Update Regarding Your WeRush Review')
                ->line("Your review for '{$this->review->product->name}' was reviewed by our moderation concierge team.")
                ->line("Reason: " . ($this->review->rejection_reason ?? 'Does not comply with community guidelines.'))
                ->line("Feel free to submit an updated review.");
        }

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'review_id'    => $this->review->id,
            'product_name' => $this->review->product->name,
            'status'       => $this->review->status->value,
        ];
    }
}
