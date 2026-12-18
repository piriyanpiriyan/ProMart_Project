<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Notifications\Notification;

class ListingApprovalNotification extends Notification
{
    public function __construct(public Listing $listing, public bool $approved)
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
        return [
            'category' => 'listing',
            'title' => $this->approved ? 'Listing approved' : 'Listing approval removed',
            'message' => $this->approved
                ? 'Your listing "' . $this->listing->title . '" has been approved and is now eligible to appear publicly.'
                : 'Your listing "' . $this->listing->title . '" is no longer approved and is hidden from the public marketplace.',
            'listing_id' => $this->listing->id,
            'approved' => $this->approved,
            'url' => route('company.listings.index', [], false),
        ];
    }
}
