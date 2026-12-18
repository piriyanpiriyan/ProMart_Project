<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class InquiryRepliedNotification extends Notification
{
    public function __construct(public Inquiry $inquiry)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $subject = $this->inquiry->subject ?: 'General inquiry';
        $company = $this->inquiry->company?->company_name ?? 'The company';

        return [
            'category' => 'inquiry',
            'title' => 'New reply to your inquiry',
            'message' => $company . ' replied to "' . $subject . '".',
            'reply' => Str::limit((string) $this->inquiry->reply, 160),
            'inquiry_id' => $this->inquiry->id,
            'url' => route('dashboard', [], false),
        ];
    }
}
