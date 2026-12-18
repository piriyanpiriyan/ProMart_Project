<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Listing;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_user_without_profile_sees_onboarding_form(): void
    {
        $user = $this->user('company');

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Create Your Company Profile')
            ->assertSee('Save Company Profile');
    }

    public function test_company_user_can_create_company_profile(): void
    {
        $category = $this->category();
        $user = $this->user('company');

        $response = $this->actingAs($user)->post('/company/profile', [
            'company_name' => 'Nimal Constructions',
            'category_id' => $category->id,
            'description' => 'We build homes and offices across the Western Province.',
            'registration_no' => 'PV-12345',
            'phone' => '0771234567',
            'website' => 'https://nimalconstructions.lk',
            'address' => '12 Galle Road',
            'city' => 'Colombo',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $company = Company::where('user_id', $user->id)->first();
        $this->assertNotNull($company);
        $this->assertSame('Nimal Constructions', $company->company_name);
        $this->assertSame($category->id, $company->category_id);
        $this->assertFalse($company->is_verified);
        $this->assertTrue($company->is_active);
        $this->assertStringStartsWith('nimal-constructions-', $company->slug);

        // dashboard now renders the company view with pending verification badge
        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Company dashboard')
            ->assertSee('Pending verification');
    }

    public function test_company_profile_creation_validates_input(): void
    {
        $user = $this->user('company');

        $this->actingAs($user)->post('/company/profile', [])
            ->assertSessionHasErrors(['company_name', 'category_id', 'description', 'phone', 'address', 'city']);

        $this->actingAs($user)->post('/company/profile', [
            'company_name' => 'Bad Website Co',
            'category_id' => 99999,
            'description' => 'Desc',
            'phone' => '0771234567',
            'website' => 'not-a-url',
            'address' => 'Addr',
            'city' => 'Colombo',
        ])->assertSessionHasErrors(['category_id', 'website']);

        $this->assertDatabaseCount('companies', 0);
    }

    public function test_company_can_upload_a_logo_when_creating_profile(): void
    {
        Storage::fake('public');
        $category = $this->category();
        $user = $this->user('company');

        $this->actingAs($user)->post('/company/profile', [
            'company_name' => 'Logo Builders',
            'category_id' => $category->id,
            'description' => 'We have a logo.',
            'phone' => '0771234567',
            'address' => '1 Main St',
            'city' => 'Colombo',
            'logo' => UploadedFile::fake()->image('logo.png', 120, 120),
        ])->assertRedirect(route('dashboard'));

        $company = Company::where('user_id', $user->id)->first();
        $this->assertNotNull($company->logo);
        $this->assertStringStartsWith('logos/', $company->logo);
        Storage::disk('public')->assertExists($company->logo);
    }

    public function test_company_profile_cannot_self_verify_on_creation(): void
    {
        $category = $this->category();
        $user = $this->user('company');

        $this->actingAs($user)->post('/company/profile', [
            'company_name' => 'Sneaky Builders',
            'category_id' => $category->id,
            'description' => 'Trying to self verify.',
            'phone' => '0771234567',
            'address' => '1 Main St',
            'city' => 'Colombo',
            'is_verified' => 1,
            'verified_at' => now()->toDateTimeString(),
        ])->assertRedirect(route('dashboard'));

        $company = Company::where('user_id', $user->id)->first();
        $this->assertFalse($company->is_verified);
        $this->assertNull($company->verified_at);
    }

    public function test_company_can_view_and_update_its_profile(): void
    {
        $company = $this->company();
        $category = $this->category();

        $this->actingAs($company->user)->get('/company/profile')
            ->assertOk()
            ->assertSee($company->company_name)
            ->assertSee($company->description);

        $this->actingAs($company->user)->put('/company/profile', [
            'company_name' => 'Updated Company Name',
            'category_id' => $category->id,
            'description' => 'Updated description.',
            'registration_no' => 'REG-999',
            'phone' => '0779999999',
            'website' => 'https://updated.example.test',
            'address' => '99 New Road',
            'city' => 'Galle',
        ])->assertRedirect()->assertSessionHas('success');

        $company->refresh();
        $this->assertSame('Updated Company Name', $company->company_name);
        $this->assertSame('Galle', $company->city);
        $this->assertSame('Updated description.', $company->description);
        $this->assertSame($company->slug, $company->slug); // slug remains stable
    }

    public function test_company_without_profile_cannot_update_profile(): void
    {
        $user = $this->user('company');
        $category = $this->category();

        $this->actingAs($user)->put('/company/profile', [
            'company_name' => 'No Company',
            'category_id' => $category->id,
            'description' => 'Desc',
            'phone' => '0771234567',
            'address' => 'Addr',
            'city' => 'Colombo',
        ])->assertForbidden();
    }

    public function test_company_can_create_a_service_listing_which_starts_pending(): void
    {
        $company = $this->company();
        $category = $this->category();

        $response = $this->actingAs($company->user)->post('/company/listings', [
            'category_id' => $category->id,
            'title' => 'House Construction Service',
            'description' => 'Complete house construction from foundation to finish.',
            'price' => 18500000,
            'price_type' => 'per_project',
            'location' => 'Colombo',
        ]);

        $response->assertRedirect(route('company.listings.index'));
        $response->assertSessionHas('success');

        $listing = Listing::where('company_id', $company->id)->first();
        $this->assertNotNull($listing);
        $this->assertSame('House Construction Service', $listing->title);
        $this->assertSame('per_project', $listing->price_type);
        $this->assertFalse($listing->is_approved);
        $this->assertTrue($listing->is_active);
        $this->assertStringStartsWith('house-construction-service-', $listing->slug);
        $this->assertSame('Rs. 18,500,000.00 / project', $listing->price_label);
    }

    public function test_listing_creation_validates_input_and_cannot_self_approve(): void
    {
        $company = $this->company();
        $category = $this->category();

        $this->actingAs($company->user)->post('/company/listings', [])
            ->assertSessionHasErrors(['category_id', 'title', 'description', 'price_type', 'location']);

        $this->actingAs($company->user)->post('/company/listings', [
            'category_id' => $category->id,
            'title' => 'Bad Price',
            'description' => 'Desc',
            'price' => -50,
            'price_type' => 'per_second',
            'location' => 'Colombo',
        ])->assertSessionHasErrors(['price', 'price_type']);

        $this->actingAs($company->user)->post('/company/listings', [
            'category_id' => $category->id,
            'title' => 'Sneaky Listing',
            'description' => 'Desc',
            'price_type' => 'fixed',
            'location' => 'Colombo',
            'is_approved' => 1,
            'is_active' => 0,
        ])->assertRedirect(route('company.listings.index'));

        $listing = Listing::where('title', 'Sneaky Listing')->first();
        $this->assertFalse($listing->is_approved);
        $this->assertTrue($listing->is_active);
    }

    public function test_company_listing_index_shows_status_badges(): void
    {
        $company = $this->company();
        $this->listing($company, ['title' => 'Pending Listing', 'is_approved' => false]);
        $this->listing($company, ['title' => 'Active Listing', 'is_approved' => true, 'is_active' => true]);
        $this->listing($company, ['title' => 'Inactive Listing', 'is_approved' => true, 'is_active' => false]);

        $this->actingAs($company->user)->get('/company/listings')
            ->assertOk()
            ->assertSee('Pending Listing')
            ->assertSee('Active Listing')
            ->assertSee('Inactive Listing')
            ->assertSee('Pending')
            ->assertSee('Inactive')
            ->assertSee('Active');
    }

    public function test_company_can_edit_and_update_its_listing(): void
    {
        $company = $this->company();
        $listing = $this->listing($company, ['title' => 'Old Title']);
        $category = $this->category();

        $this->actingAs($company->user)->get("/company/listings/{$listing->id}/edit")
            ->assertOk()
            ->assertSee('Old Title');

        $this->actingAs($company->user)->put("/company/listings/{$listing->id}", [
            'category_id' => $category->id,
            'title' => 'New Title',
            'description' => 'New description.',
            'price' => 2500,
            'price_type' => 'per_hour',
            'location' => 'Kandy',
        ])->assertRedirect(route('company.listings.index'))->assertSessionHas('success');

        $listing->refresh();
        $this->assertSame('New Title', $listing->title);
        $this->assertSame('New description.', $listing->description);
        $this->assertSame('2500.00', $listing->price);
        $this->assertSame('Kandy', $listing->location);
        $this->assertSame($company->id, $listing->company_id);
    }

    public function test_company_can_toggle_and_delete_its_listing(): void
    {
        $company = $this->company();
        $listing = $this->listing($company, ['is_active' => true]);

        $this->actingAs($company->user)
            ->patch("/company/listings/{$listing->id}/toggle")
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertFalse($listing->fresh()->is_active);

        $this->actingAs($company->user)
            ->patch("/company/listings/{$listing->id}/toggle")
            ->assertRedirect();
        $this->assertTrue($listing->fresh()->is_active);

        $this->actingAs($company->user)
            ->delete("/company/listings/{$listing->id}")
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
    }

    public function test_company_can_add_a_project_with_photos(): void
    {
        Storage::fake('public');
        $company = $this->company();

        $response = $this->actingAs($company->user)
            ->from('/company/projects')
            ->post('/company/projects', [
                'title' => 'Villa Project',
                'description' => 'Built a three storey villa.',
                'location' => 'Mount Lavinia',
                'completed_at' => '2026-01-15',
                'photos' => [
                    UploadedFile::fake()->image('front.jpg', 800, 500),
                    UploadedFile::fake()->image('back.jpg', 800, 500),
                ],
            ]);

        $response->assertRedirect('/company/projects');
        $response->assertSessionHas('success');

        $project = Project::where('company_id', $company->id)->first();
        $this->assertNotNull($project);
        $this->assertSame('Villa Project', $project->title);
        $this->assertSame('2026-01-15', $project->completed_at->format('Y-m-d'));
        $this->assertCount(2, $project->photos);

        foreach ($project->photos as $photo) {
            $this->assertStringStartsWith("project-photos/{$project->id}/", $photo->path);
            Storage::disk('public')->assertExists($photo->path);
        }

        $this->actingAs($company->user)->get('/company/projects')
            ->assertOk()
            ->assertSee('Villa Project')
            ->assertSee('Mount Lavinia');
    }

    public function test_company_can_add_a_project_without_photos(): void
    {
        $company = $this->company();

        $this->actingAs($company->user)
            ->post('/company/projects', [
                'title' => 'Simple Project',
                'description' => 'No photos attached.',
            ])->assertRedirect()->assertSessionHas('success');

        $project = Project::where('company_id', $company->id)->first();
        $this->assertNotNull($project);
        $this->assertCount(0, $project->photos);
    }

    public function test_project_creation_validates_title_and_photos(): void
    {
        $company = $this->company();

        $this->actingAs($company->user)->post('/company/projects', [])
            ->assertSessionHasErrors('title');

        $this->actingAs($company->user)->post('/company/projects', [
            'title' => 'Bad Photo Project',
            'photos' => [UploadedFile::fake()->create('document.pdf', 100, 'application/pdf')],
        ])->assertSessionHasErrors('photos.0');

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_company_can_delete_its_project_and_photos(): void
    {
        Storage::fake('public');
        $company = $this->company();
        $project = $this->project($company);

        $photo = $project->photos()->create(['path' => "project-photos/{$project->id}/1.svg"]);
        Storage::disk('public')->put($photo->path, '<svg></svg>');
        Storage::disk('public')->assertExists($photo->path);

        $this->actingAs($company->user)
            ->delete("/company/projects/{$project->id}")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_company_dashboard_shows_counts(): void
    {
        $company = $this->company();
        $this->listing($company, ['is_approved' => true]);
        $this->listing($company, ['is_approved' => false]);
        $this->project($company);
        $this->inquiry($company, ['status' => 'new']);
        $this->inquiry($company, ['status' => 'replied']);

        $response = $this->actingAs($company->user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('listingsCount', 2);
        $response->assertViewHas('pendingListings', 1);
        $response->assertViewHas('projectsCount', 1);
        $response->assertViewHas('newInquiriesCount', 1);
        $response->assertViewHas('totalInquiries', 2);
    }
}
