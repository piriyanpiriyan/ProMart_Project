@component('mail::message')
# Welcome to ProMart.lk — Your Customer Account

Dear {{ $user->name }},

Thank you for registering on **ProMart.lk**, the construction and engineering service marketplace.

Your account has been created successfully with the role **Customer**. Here's what you can do next:

- **Search verified companies** — Use the search bar or browse categories to find construction and engineering service providers.
- **View company profiles** — Inspect profiles, projects, Trust Scores, and Success Analysis.
- **Submit an inquiry** — Send a structured inquiry to any company with optional subject, phone, and message.
- **Track your inquiries** — View your recent inquiries and their status from your dashboard.
- **Compare companies** — Check rankings and Success Analysis to make informed decisions.

If you did not create this account, please contact the platform administrator.

Best regards,  
The ProMart.lk Team

@component('mail::button', ['url' => route('dashboard')])
Explore Dashboard
@endcomponent

@endcomponent>
