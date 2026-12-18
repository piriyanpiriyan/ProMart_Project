<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_submit_an_inquiry(): void
    {
        $company = $this->company();

        $this->post('/inquiries', [
            'company_id' => $company->id,
            'name' => 'Guest',
            'email' => 'guest@example.test',
            'message' => 'Hello',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_authenticated_customer_can_submit_an_inquiry_to_a_public_company(): void
    {
        $customer = $this->user('customer', ['name' => 'Kasun Perera', 'email' => 'kasun@example.test']);
        $company = $this->company();
        $listing = $this->listing($company);

        $response = $this->actingAs($customer)
            ->from('/companies/' . $company->slug)
            ->post('/inquiries', [
                'company_id' => $company->id,
                'listing_id' => $listing->id,
                'name' => 'Kasun Perera',
                'email' => 'kasun@example.test',
                'phone' => '0771234567',
                'subject' => 'House construction quote',
                'message' => 'I would like a quote for building a house.',
            ]);

        $response->assertRedirect('/companies/' . $company->slug);
        $response->assertSessionHas('success');

        $inquiry = Inquiry::first();
        $this->assertNotNull($inquiry);
        $this->assertSame($company->id, $inquiry->company_id);
        $this->assertSame($listing->id, $inquiry->listing_id);
        $this->assertSame($customer->id, $inquiry->user_id);
        $this->assertSame('new', $inquiry->status);
        $this->assertSame('House construction quote', $inquiry->subject);
        $this->assertSame('I would like a quote for building a house.', $inquiry->message);
        $this->assertNull($inquiry->reply);
    }

    public function test_inquiry_submission_validates_required_fields_and_email(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();

        $this->actingAs($customer)->post('/inquiries', [])
            ->assertSessionHasErrors(['company_id', 'name', 'email', 'message']);

        $this->actingAs($customer)->post('/inquiries', [
            'company_id' => $company->id,
            'name' => 'Test',
            'email' => 'not-an-email',
            'message' => 'Hello',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_inquiry_cannot_target_unverified_or_inactive_company(): void
    {
        $customer = $this->user('customer');
        $verified = $this->company();
        $unverified = $this->company(null, ['is_verified' => false]);
        $inactive = $this->company(null, ['is_active' => false]);

        foreach ([$unverified, $inactive] as $target) {
            $this->actingAs($customer)->post('/inquiries', [
                'company_id' => $target->id,
                'name' => 'Test',
                'email' => 'test@example.test',
                'message' => 'Hello',
            ])->assertSessionHasErrors('company_id');
        }

        $this->actingAs($customer)->post('/inquiries', [
            'company_id' => 999999,
            'name' => 'Test',
            'email' => 'test@example.test',
            'message' => 'Hello',
        ])->assertSessionHasErrors('company_id');

        $this->assertDatabaseCount('inquiries', 0);
        $this->assertNotSame($verified->id, $unverified->id);
    }

    public function test_inquiry_listing_must_be_an_approved_active_listing_of_the_same_company(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $otherCompany = $this->company();

        $pendingListing = $this->listing($company, ['title' => 'Pending Listing']);
        $pendingListing->update(['is_approved' => false]);

        $otherListing = $this->listing($otherCompany, ['title' => 'Other Listing']);

        foreach ([$pendingListing, $otherListing] as $listing) {
            $this->actingAs($customer)->post('/inquiries', [
                'company_id' => $company->id,
                'listing_id' => $listing->id,
                'name' => 'Test',
                'email' => 'test@example.test',
                'message' => 'Hello',
            ])->assertSessionHasErrors('listing_id');
        }

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_status_cannot_be_injected_when_submitting_an_inquiry(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();

        $this->actingAs($customer)->post('/inquiries', [
            'company_id' => $company->id,
            'name' => 'Injection Test',
            'email' => 'inject@example.test',
            'message' => 'Hello',
            'status' => 'closed',
            'reply' => 'Injected reply',
        ])->assertSessionHas('success');

        $inquiry = Inquiry::first();
        $this->assertSame('new', $inquiry->status);
        $this->assertNull($inquiry->reply);
    }

    public function test_company_sees_received_inquiries_on_dashboard_and_index(): void
    {
        $owner = $this->company(null, ['company_name' => 'Owner Company']);
        $other = $this->company(null, ['company_name' => 'Other Company']);

        $mine = $this->inquiry($owner, ['name' => 'My Customer', 'subject' => 'My Subject']);
        $theirs = $this->inquiry($other, ['name' => 'Other Customer', 'subject' => 'Other Subject']);

        $this->actingAs($owner->user)->get('/company/inquiries')
            ->assertOk()
            ->assertSee('My Customer')
            ->assertSee('My Subject')
            ->assertDontSee('Other Customer')
            ->assertDontSee('Other Subject');

        $this->actingAs($owner->user)->get('/company/inquiries/' . $mine->id)
            ->assertOk()
            ->assertSee('My Customer')
            ->assertSee($mine->message);

        $this->actingAs($owner->user)->get('/company/inquiries/' . $theirs->id)
            ->assertForbidden();
    }

    public function test_company_can_reply_to_an_inquiry(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['status' => 'new']);

        $response = $this->actingAs($company->user)
            ->from('/company/inquiries/' . $inquiry->id)
            ->post("/inquiries/{$inquiry->id}/reply", [
                'reply' => 'Thank you for contacting us. We will call you today.',
            ]);

        $response->assertRedirect('/company/inquiries/' . $inquiry->id);
        $response->assertSessionHas('success');

        $inquiry->refresh();
        $this->assertSame('replied', $inquiry->status);
        $this->assertSame('Thank you for contacting us. We will call you today.', $inquiry->reply);
    }

    public function test_reply_requires_a_message(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['status' => 'contacted']);

        $this->actingAs($company->user)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => ''])
            ->assertSessionHasErrors('reply');

        $this->assertSame('contacted', $inquiry->fresh()->status);
        $this->assertNull($inquiry->fresh()->reply);
    }

    public function test_company_cannot_reply_to_solved_or_closed_inquiries(): void
    {
        $company = $this->company();

        foreach (['solved', 'closed'] as $status) {
            $inquiry = $this->inquiry($company, ['status' => $status]);

            $this->actingAs($company->user)
                ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Late reply'])
                ->assertSessionHas('error');

            $this->assertSame($status, $inquiry->fresh()->status);
            $this->assertNull($inquiry->fresh()->reply);
        }
    }

    public function test_non_company_users_cannot_reply(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company);

        $this->actingAs($this->user('customer'))
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Nope'])
            ->assertForbidden();

        $this->actingAs($this->user('admin'))
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Nope'])
            ->assertForbidden();

        $this->assertNull($inquiry->fresh()->reply);
    }

    public function test_company_can_move_inquiry_through_valid_status_transitions(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['status' => 'new']);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'contacted'])
            ->assertSessionHas('success');
        $this->assertSame('contacted', $inquiry->fresh()->status);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'solved'])
            ->assertSessionHas('success');
        $this->assertSame('solved', $inquiry->fresh()->status);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'closed'])
            ->assertSessionHas('success');
        $this->assertSame('closed', $inquiry->fresh()->status);
    }

    public function test_invalid_status_transitions_are_rejected(): void
    {
        $company = $this->company();

        $cases = [
            ['new', 'replied'],
            ['new', 'new'],
            ['contacted', 'contacted'],
            ['contacted', 'new'],
            ['replied', 'contacted'],
            ['replied', 'new'],
            ['solved', 'replied'],
            ['solved', 'contacted'],
            ['closed', 'new'],
            ['closed', 'solved'],
            ['closed', 'closed'],
        ];

        foreach ($cases as [$from, $to]) {
            $inquiry = $this->inquiry($company, ['status' => $from]);

            $this->actingAs($company->user)
                ->patch("/inquiries/{$inquiry->id}/status", ['status' => $to])
                ->assertSessionHas('error');

            $this->assertSame($from, $inquiry->fresh()->status, "Transition {$from} -> {$to} should be rejected");
        }
    }

    public function test_unknown_status_value_is_rejected_by_validation(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['status' => 'new']);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'archived'])
            ->assertSessionHasErrors('status');

        $this->assertSame('new', $inquiry->fresh()->status);
    }

    public function test_company_can_close_an_open_inquiry_but_not_an_already_closed_one(): void
    {
        $company = $this->company();
        $open = $this->inquiry($company, ['status' => 'new']);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$open->id}/close")
            ->assertSessionHas('success');
        $this->assertSame('closed', $open->fresh()->status);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$open->id}/close")
            ->assertSessionHas('error');
        $this->assertSame('closed', $open->fresh()->status);
    }

    public function test_admin_can_update_inquiry_status(): void
    {
        $admin = $this->user('admin');
        $inquiry = $this->inquiry($this->company(), ['status' => 'new']);

        $this->actingAs($admin)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'contacted'])
            ->assertSessionHas('success');

        $this->assertSame('contacted', $inquiry->fresh()->status);
    }

    public function test_status_actions_shown_in_company_view_match_the_current_status(): void
    {
        $company = $this->company();

        $new = $this->inquiry($company, ['status' => 'new']);
        $this->actingAs($company->user)
            ->get("/company/inquiries/{$new->id}")
            ->assertOk()
            ->assertSee('Update Status')
            ->assertSee('Mark as Contacted')
            ->assertSee('Mark as Solved')
            ->assertSee('Mark as Closed')
            ->assertDontSee('Mark as Replied');

        $replied = $this->inquiry($company, ['status' => 'replied', 'reply' => 'Already answered']);
        $this->actingAs($company->user)
            ->get("/company/inquiries/{$replied->id}")
            ->assertOk()
            ->assertSee('Mark as Solved')
            ->assertSee('Mark as Closed')
            ->assertDontSee('Mark as Contacted')
            ->assertDontSee('Mark as Replied');

        $closed = $this->inquiry($company, ['status' => 'closed']);
        $this->actingAs($company->user)
            ->get("/company/inquiries/{$closed->id}")
            ->assertOk()
            ->assertDontSee('Update Status')
            ->assertDontSee('Mark as Solved')
            ->assertSee('can no longer be modified');
    }

    public function test_customer_dashboard_counts_all_of_their_inquiries(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();

        for ($i = 1; $i <= 7; $i++) {
            $this->inquiry($company, ['user_id' => $customer->id, 'subject' => "Inquiry {$i}"]);
        }

        $response = $this->actingAs($customer)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('myInquiriesCount', 7);
        $this->assertCount(5, $response->viewData('myInquiries'));
    }
}
