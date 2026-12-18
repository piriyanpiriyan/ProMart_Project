<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Listing;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_routes(): void
    {
        $company = $this->company();
        $listing = $this->listing($company);
        $project = $this->project($company);
        $inquiry = $this->inquiry($company);

        $this->get('/dashboard')->assertRedirect(route('login'));

        foreach ([
            '/company/profile',
            '/company/listings',
            '/company/listings/create',
            '/company/projects',
            '/company/inquiries',
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->post('/company/listings', [])->assertRedirect(route('login'));
        $this->patch("/company/listings/{$listing->id}/toggle")->assertRedirect(route('login'));
        $this->delete("/company/listings/{$listing->id}")->assertRedirect(route('login'));
        $this->delete("/company/projects/{$project->id}")->assertRedirect(route('login'));
        $this->post('/inquiries', [])->assertRedirect(route('login'));
        $this->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'x'])->assertRedirect(route('login'));
        $this->patch("/inquiries/{$inquiry->id}/status", ['status' => 'closed'])->assertRedirect(route('login'));

        foreach ([
            '/admin/companies',
            '/admin/companies/' . $company->id,
            '/admin/listings',
            '/admin/users',
            '/admin/inquiries',
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }

        $this->patch("/admin/companies/{$company->id}/verify")->assertRedirect(route('login'));
        $this->patch("/admin/listings/{$listing->id}/approve")->assertRedirect(route('login'));
        $this->delete("/admin/users/{$company->user->id}")->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_company_or_admin_areas(): void
    {
        $customer = $this->user('customer');

        foreach (['/company/profile', '/company/listings', '/company/projects', '/company/inquiries'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }

        foreach (['/admin/companies', '/admin/listings', '/admin/users', '/admin/inquiries'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
    }

    public function test_company_user_cannot_access_admin_area(): void
    {
        $company = $this->company();

        foreach (['/admin/companies', '/admin/listings', '/admin/users', '/admin/inquiries'] as $url) {
            $this->actingAs($company->user)->get($url)->assertForbidden();
        }

        $this->actingAs($company->user)
            ->patch("/admin/companies/{$company->id}/verify")
            ->assertForbidden();
    }

    public function test_admin_cannot_access_company_area(): void
    {
        $admin = $this->user('admin');

        foreach (['/company/profile', '/company/listings', '/company/projects', '/company/inquiries'] as $url) {
            $this->actingAs($admin)->get($url)->assertForbidden();
        }
    }

    public function test_admin_can_access_every_admin_page(): void
    {
        $admin = $this->user('admin');
        $company = $this->company();
        $listing = $this->listing($company);
        $inquiry = $this->inquiry($company);

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Admin Dashboard');
        $this->actingAs($admin)->get('/admin/companies')->assertOk()->assertSee($company->company_name);
        $this->actingAs($admin)->get("/admin/companies/{$company->id}")->assertOk();
        $this->actingAs($admin)->get('/admin/listings')->assertOk()->assertSee($listing->title);
        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($company->user->email);
        $this->actingAs($admin)->get('/admin/inquiries')->assertOk()->assertSee($inquiry->email);
    }

    public function test_company_can_access_company_pages_when_profile_exists(): void
    {
        $company = $this->company();

        $this->actingAs($company->user)->get('/dashboard')->assertOk()->assertSee('Company dashboard');
        $this->actingAs($company->user)->get('/company/profile')->assertOk()->assertSee('Company Profile');
        $this->actingAs($company->user)->get('/company/listings')->assertOk()->assertSee('Service Listings');
        $this->actingAs($company->user)->get('/company/listings/create')->assertOk()->assertSee('Create Service Listing');
        $this->actingAs($company->user)->get('/company/projects')->assertOk()->assertSee('Project Portfolio');
        $this->actingAs($company->user)->get('/company/inquiries')->assertOk()->assertSee('Customer Inquiries');
    }

    public function test_company_without_profile_is_redirected_to_dashboard_from_company_pages(): void
    {
        $user = $this->user('company');

        foreach (['/company/profile', '/company/listings', '/company/listings/create', '/company/projects', '/company/inquiries'] as $url) {
            $this->actingAs($user)->get($url)->assertRedirect(route('dashboard'));
        }
    }

    public function test_company_cannot_modify_another_companys_resources(): void
    {
        $owner = $this->company();
        $other = $this->company();

        $listing = $this->listing($owner);
        $project = $this->project($owner);
        $inquiry = $this->inquiry($owner);

        $attacker = $other->user;

        $this->actingAs($attacker)->get("/company/listings/{$listing->id}/edit")->assertForbidden();
        $this->actingAs($attacker)->put("/company/listings/{$listing->id}", [
            'category_id' => $other->category_id,
            'title' => 'Hijacked',
            'description' => 'Hijacked',
            'price_type' => 'fixed',
            'location' => 'Colombo',
        ])->assertForbidden();
        $this->actingAs($attacker)->patch("/company/listings/{$listing->id}/toggle")->assertForbidden();
        $this->actingAs($attacker)->delete("/company/listings/{$listing->id}")->assertForbidden();

        $this->actingAs($attacker)->delete("/company/projects/{$project->id}")->assertForbidden();

        $this->actingAs($attacker)->get("/company/inquiries/{$inquiry->id}")->assertForbidden();
        $this->actingAs($attacker)->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Hijacked'])->assertForbidden();
        $this->actingAs($attacker)->patch("/inquiries/{$inquiry->id}/status", ['status' => 'closed'])->assertForbidden();
        $this->actingAs($attacker)->patch("/inquiries/{$inquiry->id}/close")->assertForbidden();

        // nothing was modified
        $this->assertSame($owner->id, $listing->fresh()->company_id);
        $this->assertNotSame('Hijacked', $listing->fresh()->title);
        $this->assertTrue((bool) $listing->fresh()->is_active);
        $this->assertDatabaseHas('projects', ['id' => $project->id]);
        $this->assertSame('new', $inquiry->fresh()->status);
        $this->assertNull($inquiry->fresh()->reply);
    }

    public function test_customer_cannot_modify_inquiries(): void
    {
        $customer = $this->user('customer');
        $inquiry = $this->inquiry($this->company());

        $this->actingAs($customer)->post("/inquiries/{$inquiry->id}/reply", ['reply' => 'Hi'])->assertForbidden();
        $this->actingAs($customer)->patch("/inquiries/{$inquiry->id}/status", ['status' => 'closed'])->assertForbidden();
        $this->actingAs($customer)->patch("/inquiries/{$inquiry->id}/close")->assertForbidden();

        $this->assertSame('new', $inquiry->fresh()->status);
    }

    public function test_admin_delete_user_cannot_delete_own_account(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
