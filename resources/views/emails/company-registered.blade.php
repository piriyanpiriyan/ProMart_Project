@component('mail::message')
# Welcome to ProMart.lk — Your Company Registration

Dear {{ $user->name }},

Thank you for registering your company account on **ProMart.lk**, the construction and engineering service marketplace.

Your account has been created successfully with the role **Company**. Here are your next steps:

- **Create your company profile** — After logging in, your dashboard will show the **Create Your Company Profile** form. Complete it to appear in the marketplace.
- **Profile verification** — Your profile starts as unverified. An Administrator must verify it before your company appears publicly.
- **Publish service listings** — Add your services once your profile is verified and active.
- **Manage inquiries** — Receive and respond to customer inquiries from your dashboard.

If you did not create this account, please contact the platform administrator immediately.

Best regards,  
The ProMart.lk Team

@component('mail::button', ['url' => route('dashboard')])
Go to Dashboard
@endcomponent

@endcomponent
