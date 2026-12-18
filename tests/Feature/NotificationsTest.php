<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Notifications\CompanyVerificationNotification;
use App\Notifications\InquiryRepliedNotification;
use App\Notifications\InquiryStatusChangedNotification;
use App\Notifications\ListingApprovalNotification;
use App\Notifications\NewInquiryNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_an_inquiry_notifies_the_company_owner(): void
    {
        $customer = $this->user('customer', ['name' => 'Kasun Perera']);
        $company = $this->company();
        $listing = $this->listing($company, ['title' => 'Roof Repair']);
        $otherCompany = $this->company();
        $admin = $this->user('admin');

        $this->actingAs($customer)
            ->from('/companies/' . $company->slug)
            ->post('/inquiries', [
                'company_id' => $company->id,
                'listing_id' => $listing->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => '0771234567',
                'subject' => 'Roof leak repair',
                'message' => 'Please inspect my roof.',
            ])
            ->assertSessionHas('success');

        $inquiry = Inquiry::firstOrFail();
        $owner = $company->user;

        $this->assertSame(1, $owner->notifications()->count());

        $notification = $owner->notifications()->first();
        $this->assertSame(NewInquiryNotification::class, $notification->type);
        $this->assertSame('New inquiry received', $notification->data['title']);
        $this->assertStringContainsString('Kasun Perera', $notification->data['message']);
        $this->assertStringContainsString('Roof leak repair', $notification->data['message']);
        $this->assertSame($inquiry->id, $notification->data['inquiry_id']);
        $this->assertSame('/company/inquiries/' . $inquiry->id, $notification->data['url']);
        $this->assertNull($notification->read_at);

        // Only the targeted company's owner receives the notification.
        $this->assertSame(0, $customer->notifications()->count());
        $this->assertSame(0, $otherCompany->user->notifications()->count());
        $this->assertSame(0, $admin->notifications()->count());
    }

    public function test_company_can_open_a_new_inquiry_notification_and_is_redirected_to_it(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();

        $this->actingAs($customer)->post('/inquiries', [
            'company_id' => $company->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'subject' => 'Boundary wall',
            'message' => 'I need a boundary wall built.',
        ])->assertSessionHas('success');

        $inquiry = Inquiry::firstOrFail();
        $owner = $company->user;
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($owner)
            ->post("/notifications/{$notification->id}/read")
            ->assertRedirect('/company/inquiries/' . $inquiry->id);

        $this->assertNotNull($notification->fresh()->read_at);
        $this->assertSame(0, $owner->unreadNotifications()->count());

        $this->actingAs($owner)
            ->get('/company/inquiries/' . $inquiry->id)
            ->assertOk()
            ->assertSee('Boundary wall')
            ->assertSee('I need a boundary wall built.');
    }

    public function test_company_reply_notifies_the_customer_who_sent_the_inquiry(): void
    {
        $customer = $this->user('customer');
        $company = $this->company(null, ['company_name' => 'Lanka Build Contractors']);
        $inquiry = $this->inquiry($company, [
            'user_id' => $customer->id,
            'status' => 'new',
            'subject' => 'Kitchen renovation',
        ]);

        $this->actingAs($company->user)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'We can visit on Monday at 10am.'])
            ->assertSessionHas('success');

        $this->assertSame('replied', $inquiry->fresh()->status);
        $this->assertSame(1, $customer->notifications()->count());

        $notification = $customer->notifications()->first();
        $this->assertSame(InquiryRepliedNotification::class, $notification->type);
        $this->assertSame('New reply to your inquiry', $notification->data['title']);
        $this->assertStringContainsString('Lanka Build Contractors', $notification->data['message']);
        $this->assertStringContainsString('Kitchen renovation', $notification->data['message']);
        $this->assertSame('We can visit on Monday at 10am.', $notification->data['reply']);
        $this->assertSame($inquiry->id, $notification->data['inquiry_id']);
        $this->assertSame('/dashboard', $notification->data['url']);

        // A reply sends only the reply notification, not a duplicate status notification.
        $this->assertSame(0, $customer->notifications()->where('type', InquiryStatusChangedNotification::class)->count());
        // The company owner is not notified about their own reply.
        $this->assertSame(0, $company->user->notifications()->count());
    }

    public function test_status_updates_notify_the_linked_customer(): void
    {
        $customer = $this->user('customer');
        $company = $this->company(null, ['company_name' => 'Metro Engineering']);
        $inquiry = $this->inquiry($company, [
            'user_id' => $customer->id,
            'status' => 'contacted',
            'subject' => 'Structural drawing',
        ]);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'solved'])
            ->assertSessionHas('success');

        $this->assertSame(1, $customer->notifications()->count());

        $notification = $customer->notifications()->first();
        $this->assertSame(InquiryStatusChangedNotification::class, $notification->type);
        $this->assertSame('Inquiry status updated', $notification->data['title']);
        $this->assertSame('solved', $notification->data['status']);
        $this->assertStringContainsString('Structural drawing', $notification->data['message']);
        $this->assertStringContainsString('Metro Engineering', $notification->data['message']);
        $this->assertStringContainsString('now solved', $notification->data['message']);
        $this->assertSame('/dashboard', $notification->data['url']);
    }

    public function test_closing_an_inquiry_notifies_the_linked_customer(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'new']);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$inquiry->id}/close")
            ->assertSessionHas('success');

        $this->assertSame('closed', $inquiry->fresh()->status);
        $this->assertSame(1, $customer->notifications()->count());

        $notification = $customer->notifications()->first();
        $this->assertSame(InquiryStatusChangedNotification::class, $notification->type);
        $this->assertSame('closed', $notification->data['status']);
        $this->assertStringContainsString('now closed', $notification->data['message']);
    }

    public function test_rejected_status_transitions_do_not_notify_the_customer(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $closed = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'closed']);
        $fresh = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'new']);

        $this->actingAs($company->user)
            ->patch("/inquiries/{$closed->id}/status", ['status' => 'new'])
            ->assertSessionHas('error');

        $this->actingAs($company->user)
            ->patch("/inquiries/{$fresh->id}/status", ['status' => 'replied'])
            ->assertSessionHas('error');

        $this->actingAs($company->user)
            ->patch("/inquiries/{$fresh->id}/close")
            ->assertSessionHas('success');

        $this->actingAs($company->user)
            ->patch("/inquiries/{$fresh->id}/close")
            ->assertSessionHas('error');

        // Only the single successful close produced a notification.
        $this->assertSame(1, $customer->notifications()->count());
        $this->assertSame('closed', $customer->notifications()->first()->data['status']);
    }

    public function test_admin_status_update_notifies_the_customer(): void
    {
        $admin = $this->user('admin');
        $customer = $this->user('customer');
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'new']);

        $this->actingAs($admin)
            ->patch("/inquiries/{$inquiry->id}/status", ['status' => 'contacted'])
            ->assertSessionHas('success');

        $this->assertSame('contacted', $inquiry->fresh()->status);
        $this->assertSame(1, $customer->notifications()->count());
        $this->assertSame('contacted', $customer->notifications()->first()->data['status']);
    }

    public function test_inquiries_without_a_linked_customer_can_still_be_handled(): void
    {
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['user_id' => null, 'status' => 'new']);
        $owner = $company->user;

        $this->actingAs($owner)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Thanks for contacting us.'])
            ->assertSessionHas('success');

        $this->assertSame('replied', $inquiry->fresh()->status);

        $this->actingAs($owner)
            ->patch("/inquiries/{$inquiry->id}/close")
            ->assertSessionHas('success');

        $this->assertSame('closed', $inquiry->fresh()->status);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_admin_verification_and_revocation_notify_the_company_owner(): void
    {
        $admin = $this->user('admin');
        $company = $this->company(null, ['company_name' => 'Pending Builders', 'is_verified' => false]);
        $owner = $company->user;

        $this->actingAs($admin)
            ->patch("/admin/companies/{$company->id}/verify")
            ->assertSessionHas('success');

        $company->refresh();
        $this->assertTrue($company->is_verified);
        $this->assertNotNull($company->verified_at);
        $this->assertSame(1, $owner->notifications()->count());

        $verified = $owner->notifications()->first();
        $this->assertSame(CompanyVerificationNotification::class, $verified->type);
        $this->assertSame('Company verified', $verified->data['title']);
        $this->assertTrue($verified->data['verified']);
        $this->assertSame($company->id, $verified->data['company_id']);
        $this->assertSame('/company/profile', $verified->data['url']);
        $this->assertStringContainsString('Pending Builders', $verified->data['message']);

        $this->actingAs($admin)
            ->patch("/admin/companies/{$company->id}/verify")
            ->assertSessionHas('success');

        $company->refresh();
        $this->assertFalse($company->is_verified);
        $this->assertNull($company->verified_at);
        $this->assertSame(2, $owner->notifications()->count());

        $revoked = $owner->notifications()->get()->first(fn ($notification) => $notification->data['verified'] === false);
        $this->assertNotNull($revoked);
        $this->assertSame('Verification revoked', $revoked->data['title']);
        $this->assertStringContainsString('revoked', $revoked->data['message']);
    }

    public function test_admin_listing_approval_and_reversal_notify_the_company_owner(): void
    {
        $admin = $this->user('admin');
        $company = $this->company();
        $owner = $company->user;
        $listing = $this->listing($company, ['title' => 'Interior Painting', 'is_approved' => false]);

        $this->actingAs($admin)
            ->patch("/admin/listings/{$listing->id}/approve")
            ->assertSessionHas('success');

        $this->assertTrue($listing->fresh()->is_approved);
        $this->assertSame(1, $owner->notifications()->count());

        $approved = $owner->notifications()->first();
        $this->assertSame(ListingApprovalNotification::class, $approved->type);
        $this->assertSame('Listing approved', $approved->data['title']);
        $this->assertTrue($approved->data['approved']);
        $this->assertSame($listing->id, $approved->data['listing_id']);
        $this->assertSame('/company/listings', $approved->data['url']);
        $this->assertStringContainsString('Interior Painting', $approved->data['message']);

        $this->actingAs($admin)
            ->patch("/admin/listings/{$listing->id}/approve")
            ->assertSessionHas('success');

        $this->assertFalse($listing->fresh()->is_approved);
        $this->assertSame(2, $owner->notifications()->count());

        $revoked = $owner->notifications()->get()->first(fn ($notification) => $notification->data['approved'] === false);
        $this->assertNotNull($revoked);
        $this->assertSame('Listing approval removed', $revoked->data['title']);
        $this->assertStringContainsString('no longer approved', $revoked->data['message']);
    }

    public function test_navbar_shows_unread_notifications_and_hides_them_once_read(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $inquiry = $this->inquiry($company, [
            'user_id' => $customer->id,
            'status' => 'new',
            'subject' => 'Bathroom tiling',
        ]);

        $this->actingAs($company->user)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'We can start next week.'])
            ->assertSessionHas('success');

        $this->actingAs($customer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('bi-bell-fill', false)
            ->assertSee('New reply to your inquiry')
            ->assertSee('Bathroom tiling')
            ->assertSee('Mark all read')
            ->assertSee('View all notifications');

        $notification = $customer->notifications()->firstOrFail();

        $this->actingAs($customer)
            ->post("/notifications/{$notification->id}/read")
            ->assertRedirect('/dashboard');

        $this->actingAs($customer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('No unread notifications.')
            ->assertDontSee('New reply to your inquiry');
    }

    public function test_notifications_page_lists_notifications_and_marks_one_as_read(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $inquiry = $this->inquiry($company, [
            'user_id' => $customer->id,
            'status' => 'new',
            'subject' => 'Garden landscaping',
        ]);

        $this->actingAs($company->user)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'We can visit on Friday.'])
            ->assertSessionHas('success');

        $notification = $customer->notifications()->firstOrFail();

        $this->actingAs($customer)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('1 unread of 1 total')
            ->assertSee('New reply to your inquiry')
            ->assertSee('We can visit on Friday.')
            ->assertSee('Garden landscaping');

        $this->actingAs($customer)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect('/dashboard');

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($customer)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('0 unread of 1 total')
            ->assertSee('New reply to your inquiry')
            ->assertDontSee('1 unread of 1 total');
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $customer = $this->user('customer');
        $company = $this->company();
        $first = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'contacted', 'subject' => 'First inquiry']);
        $second = $this->inquiry($company, ['user_id' => $customer->id, 'status' => 'new', 'subject' => 'Second inquiry']);

        $this->actingAs($company->user)->patch("/inquiries/{$first->id}/status", ['status' => 'solved']);
        $this->actingAs($company->user)->post("/inquiries/{$second->id}/reply", ['reply' => 'We will call you.']);

        $this->assertSame(2, $customer->unreadNotifications()->count());

        $this->actingAs($customer)
            ->from('/notifications')
            ->post('/notifications/read-all')
            ->assertRedirect('/notifications')
            ->assertSessionHas('success');

        $this->assertSame(0, $customer->unreadNotifications()->count());
        $this->assertSame(2, $customer->notifications()->whereNotNull('read_at')->count());
    }

    public function test_user_cannot_read_another_users_notifications(): void
    {
        $owner = $this->user('customer');
        $otherUser = $this->user('customer');
        $company = $this->company();
        $inquiry = $this->inquiry($company, ['user_id' => $owner->id, 'status' => 'new']);

        $this->actingAs($company->user)
            ->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Private reply for the owner.'])
            ->assertSessionHas('success');

        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($otherUser)
            ->post("/notifications/{$notification->id}/read")
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);

        $this->actingAs($otherUser)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('No notifications yet.')
            ->assertDontSee('Private reply for the owner.');
    }

    public function test_guests_are_redirected_from_notification_routes(): void
    {
        $this->get('/notifications')->assertRedirect(route('login'));
        $this->post('/notifications/read-all')->assertRedirect(route('login'));
        $this->post('/notifications/some-notification-id/read')->assertRedirect(route('login'));
    }

    public function test_notifications_page_shows_an_empty_state(): void
    {
        $customer = $this->user('customer');

        $this->actingAs($customer)
            ->get('/notifications')
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('0 unread of 0 total')
            ->assertSee('No notifications yet.');
    }
}
