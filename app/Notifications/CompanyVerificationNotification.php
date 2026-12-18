<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Notifications\Notification;

class CompanyVerificationNotification extends Notification
{
    public function __construct(public Company $company, public bool $verified)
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
            'category' => 'company',
            'title' => $this->verified ? 'Company verified' : 'Verification revoked',
            'message' => $this->verified
                ? 'Your company "' . $this->company->company_name . '" has been verified and can now appear in the public marketplace.'
                : 'Verification for your company "' . $this->company->company_name . '" has been revoked.',
            'company_id' => $this->company->id,
            'verified' => $this->verified,
            'url' => route('company.profile.edit', [], false),
        ];
    }
}
