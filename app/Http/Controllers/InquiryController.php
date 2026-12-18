<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Inquiry;
use App\Notifications\InquiryRepliedNotification;
use App\Notifications\InquiryStatusChangedNotification;
use App\Notifications\NewInquiryNotification;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => [
                'required',
                Rule::exists('companies', 'id')
                    ->where(fn ($q) => $q->where('is_verified', true)->where('is_active', true)),
            ],
            'listing_id' => [
                'nullable',
                Rule::exists('listings', 'id')
                    ->where(fn ($q) => $q->where('company_id', $request->input('company_id'))
                        ->where('is_approved', true)
                        ->where('is_active', true)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'company_id.exists' => 'The selected company is not available for inquiries.',
            'listing_id.exists' => 'The selected service is not available for inquiries.',
        ]);

        $data['user_id'] = auth()->id();
        $data['status'] = 'new';

        $inquiry = Inquiry::create($data);

        $company = Company::find($data['company_id']);
        $company?->user?->notify(new NewInquiryNotification($inquiry));

        return back()->with('success', 'Your inquiry has been sent. The company will contact you soon.');
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate([
            'reply' => ['required', 'string', 'max:5000'],
        ]);

        $company = auth()->user()->company;

        if (!$company || $inquiry->company_id !== $company->id) {
            abort(403);
        }

        if (!in_array($inquiry->status, ['new', 'contacted', 'replied'], true)) {
            return back()->with('error', 'This inquiry is ' . $inquiry->status . ' and can no longer be replied to.');
        }

        $inquiry->update([
            'reply' => $data['reply'],
            'status' => 'replied',
        ]);

        $inquiry->user?->notify(new InquiryRepliedNotification($inquiry));

        return back()->with('success', 'Reply sent successfully.');
    }

    public function close(Inquiry $inquiry)
    {
        $this->authorizeInquiry($inquiry);

        if (!$inquiry->canTransitionTo('closed')) {
            return back()->with('error', 'This inquiry is already closed.');
        }

        $inquiry->update(['status' => 'closed']);
        $this->notifyCustomerOfStatus($inquiry, 'closed');

        return back()->with('success', 'Inquiry marked as closed.');
    }

    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $this->authorizeInquiry($inquiry);

        $data = $request->validate([
            'status' => ['required', Rule::in(Inquiry::STATUSES)],
        ]);

        if (!$inquiry->canTransitionTo($data['status'])) {
            return back()->with('error', 'Cannot change the inquiry status from "' . $inquiry->status . '" to "' . $data['status'] . '".');
        }

        $inquiry->update(['status' => $data['status']]);
        $this->notifyCustomerOfStatus($inquiry, $data['status']);

        return back()->with('success', 'Inquiry status updated to "' . ucfirst($data['status']) . '".');
    }

    private function notifyCustomerOfStatus(Inquiry $inquiry, string $status): void
    {
        $inquiry->user?->notify(new InquiryStatusChangedNotification($inquiry, $status));
    }

    private function authorizeInquiry(Inquiry $inquiry): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        $company = $user->company;

        if (!$company || $inquiry->company_id !== $company->id) {
            abort(403);
        }
    }
}
