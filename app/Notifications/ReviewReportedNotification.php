<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Domains\Reviews\Models\ReviewReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewReportedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly ReviewReport $report,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Review Flagged for Review')
            ->line("Review #{$this->report->review_id} has been reported for '{$this->report->reason->value}'.")
            ->line("Reported by customer: {$this->report->user->name}")
            ->line("Details: " . ($this->report->details ?? 'N/A'))
            ->action('Inspect Report in Panel', route('admin.reviews.index') . '?reported=1');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'report_id' => $this->report->id,
            'review_id' => $this->report->review_id,
            'reason'    => $this->report->reason->value,
        ];
    }
}
