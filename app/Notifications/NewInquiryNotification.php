<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Notifications\Notification;

class NewInquiryNotification extends Notification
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

        return [
            'category' => 'inquiry',
            'title' => 'New inquiry received',
            'message' => $this->inquiry->name . ' sent a new inquiry: "' . $subject . '".',
            'inquiry_id' => $this->inquiry->id,
            'url' => route('company.inquiries.show', $this->inquiry, false),
        ];
    }
}
