<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Notifications\Notification;

class InquiryStatusChangedNotification extends Notification
{
    public function __construct(public Inquiry $inquiry, public string $status)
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
        $company = $this->inquiry->company?->company_name ?? 'the company';

        return [
            'category' => 'inquiry',
            'title' => 'Inquiry status updated',
            'message' => 'Your inquiry "' . $subject . '" to ' . $company . ' is now ' . $this->status . '.',
            'inquiry_id' => $this->inquiry->id,
            'status' => $this->status,
            'url' => route('dashboard', [], false),
        ];
    }
}
