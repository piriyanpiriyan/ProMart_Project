<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAndMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_an_empty_database(): void
    {
        $this->get('/')->assertOk()->assertSee('ProMart')->assertSee('Browse by Category');
    }

    public function test_home_page_shows_stats_categories_and_only_public_companies(): void
    {
        $category = $this->category(['name' => 'General Contracting']);
        $visible = $this->company(null, ['company_name' => 'Visible Builders', 'category_id' => $category->id]);
        $unverified = $this->company(null, ['company_name' => 'Hidden Unverified', 'category_id' => $category->id, 'is_verified' => false]);
        $inactive = $this->company(null, ['company_name' => 'Hidden Inactive', 'category_id' => $category->id, 'is_active' => false]);

        $this->listing($visible, ['title' => 'Visible Service']);
        $this->listing($unverified, ['title' => 'Hidden Service']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Visible Builders');
        $response->assertSee('Visible Service');
        $response->assertSee('General Contracting');

        $response->assertDontSee('Hidden Unverified');
        $response->assertDontSee('Hidden Inactive');
        $response->assertDontSee('Hidden Service');

        $response->assertViewHas('stats', function (array $stats) {
            return $stats['companies'] === 1
                && $stats['listings'] === 1
                && $stats['categories'] === 1;
        });
    }

    public function test_marketplace_lists_only_verified_active_companies(): void
    {
        $category = $this->category(['name' => 'Civil Engineering']);

        $open = $this->company(null, ['company_name' => 'Open Engineering', 'category_id' => $category->id]);
        $unverified = $this->company(null, ['company_name' => 'Unverified Works', 'is_verified' => false]);
        $inactive = $this->company(null, ['company_name' => 'Inactive Works', 'is_active' => false]);

        $response = $this->get('/marketplace');

        $response->assertOk();
        $response->assertSee('Open Engineering');
        $response->assertSee('Trust Score');
        $response->assertDontSee('Unverified Works');
        $response->assertDontSee('Inactive Works');
    }

    public function test_keyword_search_matches_name_description_city_and_service_listing_title(): void
    {
        $alpha = $this->company(null, [
            'company_name' => 'Alpha Roofing',
            'description' => 'Specialists in metal roofing systems.',
            'city' => 'Colombo',
        ]);
        $beta = $this->company(null, [
            'company_name' => 'Beta Engineering',
            'description' => 'Structural consultancy.',
            'city' => 'Jaffna',
        ]);
        $this->listing($beta, ['title' => 'Solar Panel Installation']);

        $hidden = $this->company(null, [
            'company_name' => 'Gamma Hidden',
            'description' => 'Also does Solar Panel Installation.',
            'is_verified' => false,
        ]);
        $this->listing($hidden, ['title' => 'Solar Panel Installation']);

        // by name
        $this->get('/marketplace?q=Alpha')
            ->assertOk()->assertSee('Alpha Roofing')
            ->assertDontSee('Beta Engineering');

        // by description
        $this->get('/marketplace?q=roofing')
            ->assertOk()->assertSee('Alpha Roofing')
            ->assertDontSee('Beta Engineering');

        // by city
        $this->get('/marketplace?q=Jaffna')
            ->assertOk()->assertSee('Beta Engineering')
            ->assertDontSee('Alpha Roofing');

        // by service listing title (only public companies)
        $this->get('/marketplace?q=Solar')
            ->assertOk()->assertSee('Beta Engineering')
            ->assertDontSee('Alpha Roofing')
            ->assertDontSee('Gamma Hidden');

        // no match
        $this->get('/marketplace?q=nothing-matches-this')
            ->assertOk()->assertSee('No companies match your search');
    }

    public function test_category_and_city_filters(): void
    {
        $electrical = $this->category(['name' => 'Electrical Services']);
        $plumbing = $this->category(['name' => 'Plumbing Services']);

        $colomboElectrical = $this->company(null, [
            'company_name' => 'Colombo Sparks',
            'category_id' => $electrical->id,
            'city' => 'Colombo',
        ]);
        $jaffnaPlumbing = $this->company(null, [
            'company_name' => 'Jaffna Pipes',
            'category_id' => $plumbing->id,
            'city' => 'Jaffna',
        ]);

        $this->get('/marketplace?category=' . $electrical->id)
            ->assertOk()->assertSee('Colombo Sparks')->assertDontSee('Jaffna Pipes');

        $this->get('/marketplace?city=Jaffna')
            ->assertOk()->assertSee('Jaffna Pipes')->assertDontSee('Colombo Sparks');

        $this->get('/marketplace?category=' . $plumbing->id . '&city=Jaffna')
            ->assertOk()->assertSee('Jaffna Pipes');
    }

    public function test_results_can_be_sorted_by_name(): void
    {
        $this->company(null, ['company_name' => 'Zeta Builders']);
        $this->company(null, ['company_name' => 'Alpha Builders']);
        $this->company(null, ['company_name' => 'Mid Builders']);

        $this->get('/marketplace?sort=name')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Builders', 'Mid Builders', 'Zeta Builders']);
    }

    public function test_results_are_paginated_nine_per_page(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $this->company(null, ['company_name' => sprintf('Paged Company %02d', $i)]);
        }

        $first = $this->get('/marketplace');
        $first->assertOk();
        $paginator = $first->viewData('companies');
        $this->assertSame(9, $paginator->count());
        $this->assertSame(11, $paginator->total());
        $this->assertSame(2, $paginator->lastPage());
        $this->assertSame(1, $paginator->currentPage());

        $second = $this->get('/marketplace?page=2');
        $second->assertOk();
        $this->assertSame(2, $second->viewData('companies')->count());
        $this->assertSame(2, $second->viewData('companies')->currentPage());
    }

    public function test_search_keeps_filters_in_pagination_links(): void
    {
        $category = $this->category();

        for ($i = 1; $i <= 10; $i++) {
            $this->company(null, ['company_name' => "Filtered {$i}", 'category_id' => $category->id]);
        }

        $response = $this->get('/marketplace?category=' . $category->id . '&sort=name');

        $response->assertOk();
        $response->assertSee('category=' . $category->id, false);
        $response->assertSee('sort=name', false);
        $this->assertSame(10, $response->viewData('companies')->total());
    }

    public function test_company_profile_shows_approved_active_services_projects_and_trust_score(): void
    {
        $company = $this->company(null, [
            'company_name' => 'Profile Builders',
            'description' => 'We build quality homes.',
            'slug' => 'profile-builders',
            'city' => 'Kandy',
        ]);

        $this->listing($company, ['title' => 'Approved Active Service']);
        $this->listing($company, ['title' => 'Pending Service', 'is_approved' => false]);
        $this->listing($company, ['title' => 'Inactive Service', 'is_active' => false]);

        $project = $this->project($company, ['title' => 'Completed Villa Project']);
        $project->photos()->create(['path' => 'project-photos/1/1.svg']);

        $response = $this->get('/companies/profile-builders');

        $response->assertOk();
        $response->assertSee('Profile Builders');
        $response->assertSee('We build quality homes.');
        $response->assertSee('Approved Active Service');
        $response->assertDontSee('Pending Service');
        $response->assertDontSee('Inactive Service');
        $response->assertSee('Completed Villa Project');
        $response->assertSee('View Success Analysis');
        $response->assertSee('Trust Score');
        $response->assertSee('send an inquiry');
    }

    public function test_company_profile_trust_score_uses_the_scoring_service(): void
    {
        $company = $this->company(null, ['slug' => 'scored-company']);
        $this->listing($company, ['title' => 'One']);
        $this->listing($company, ['title' => 'Two']);
        $this->project($company);

        // verified 30 + 2 listings 20 + 1 project 15 = 65 -> Trusted
        $this->get('/companies/scored-company')
            ->assertOk()
            ->assertSee('Trusted')
            ->assertSee('65/100');
    }

    public function test_company_website_link_handles_full_urls_and_bare_domains(): void
    {
        $this->company(null, [
            'slug' => 'full-url-co',
            'website' => 'https://full-url.example.lk',
        ]);
        $this->company(null, [
            'slug' => 'bare-domain-co',
            'website' => 'bare-domain.lk',
        ]);

        $this->get('/companies/full-url-co')
            ->assertOk()
            ->assertSee('href="https://full-url.example.lk"', false)
            ->assertDontSee('//https://full-url.example.lk', false);

        $this->get('/companies/bare-domain-co')
            ->assertOk()
            ->assertSee('href="https://bare-domain.lk"', false);
    }

    public function test_unverified_inactive_or_missing_company_profiles_return_404(): void
    {
        $unverified = $this->company(null, ['slug' => 'unverified-co', 'is_verified' => false]);
        $inactive = $this->company(null, ['slug' => 'inactive-co', 'is_active' => false]);

        $this->get('/companies/unverified-co')->assertNotFound();
        $this->get('/companies/inactive-co')->assertNotFound();
        $this->get('/companies/does-not-exist')->assertNotFound();
    }

    public function test_company_profile_hides_unapproved_public_pages_but_owner_dashboard_still_works(): void
    {
        $company = $this->company(null, ['slug' => 'unverified-owner', 'is_verified' => false]);

        $this->actingAs($company->user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Pending verification');

        $this->get('/companies/unverified-owner')->assertNotFound();
    }

    public function test_listing_page_is_visible_for_approved_active_listings_of_public_companies(): void
    {
        $company = $this->company(null, ['company_name' => 'Listing Owner Co']);
        $listing = $this->listing($company, ['title' => 'Featured Service', 'slug' => 'featured-service']);

        $this->get('/listings/featured-service')
            ->assertOk()
            ->assertSee('Featured Service')
            ->assertSee('Listing Owner Co')
            ->assertSee('Request this Service')
            ->assertSee('login');
    }

    public function test_listing_page_returns_404_when_not_public(): void
    {
        $company = $this->company(null);
        $pending = $this->listing($company, ['slug' => 'pending-listing', 'is_approved' => false]);
        $inactive = $this->listing($company, ['slug' => 'inactive-listing', 'is_active' => false]);

        $unverified = $this->company(null, ['is_verified' => false]);
        $ofUnverified = $this->listing($unverified, ['slug' => 'unverified-listing']);

        $inactiveCompany = $this->company(null, ['is_active' => false]);
        $ofInactiveCompany = $this->listing($inactiveCompany, ['slug' => 'inactive-company-listing']);

        $this->get('/listings/pending-listing')->assertNotFound();
        $this->get('/listings/inactive-listing')->assertNotFound();
        $this->get('/listings/unverified-listing')->assertNotFound();
        $this->get('/listings/inactive-company-listing')->assertNotFound();
        $this->get('/listings/missing-listing')->assertNotFound();
    }

    public function test_listing_page_shows_related_public_listings_only(): void
    {
        $category = $this->category();
        $company = $this->company(null, ['category_id' => $category->id]);
        $main = $this->listing($company, ['title' => 'Main Service', 'slug' => 'main-service']);
        $related = $this->listing($company, ['title' => 'Related Service', 'is_approved' => true]);
        $hidden = $this->listing($company, ['title' => 'Hidden Related', 'is_approved' => false]);

        $other = $this->company(null, ['is_verified' => false]);
        $hiddenOther = $this->listing($other, ['title' => 'Unverified Related']);

        $this->get('/listings/main-service')
            ->assertOk()
            ->assertSee('Related Service')
            ->assertDontSee('Hidden Related')
            ->assertDontSee('Unverified Related');
    }

    public function test_success_analysis_overview_renders_with_data(): void
    {
        $strong = $this->company(null, ['company_name' => 'Strong Builders']);
        $this->listing($strong, ['title' => 'A']);
        $this->listing($strong, ['title' => 'B']);
        $this->listing($strong, ['title' => 'C']);
        $this->project($strong, ['title' => 'P1']);
        $this->project($strong, ['title' => 'P2']);
        $this->inquiry($strong, ['status' => 'solved']);
        $this->inquiry($strong, ['status' => 'replied']);

        $weak = $this->company(null, ['company_name' => 'New Venture', 'is_verified' => false]);

        $response = $this->get('/companies/success');

        $response->assertOk();
        $response->assertSee('Company Success Analysis');
        $response->assertSee('Strong Builders');
        $response->assertSee('New Venture');
        $response->assertSee('Future Success Projection');
        $this->assertCount(2, $response->viewData('companies'));
    }

    public function test_success_analysis_overview_renders_with_no_companies(): void
    {
        // Regression: the overview used to call ->first()->futureScore on an empty collection.
        $response = $this->get('/companies/success');

        $response->assertOk();
        $response->assertSee('No companies yet');
        $this->assertSame(0, $response->viewData('avgCurrent'));
        $this->assertSame(0, $response->viewData('avgFuture'));
    }

    public function test_per_company_success_analysis_shows_scores_factors_and_market_position(): void
    {
        $company = $this->company(null, ['company_name' => 'Analysed Builders']);
        $this->listing($company, ['title' => 'A']);
        $this->listing($company, ['title' => 'B']);
        $this->project($company);
        $this->inquiry($company, ['status' => 'replied']);

        $this->company(null, ['company_name' => 'Other Co']);

        $response = $this->get(route('companies.success.show', $company));

        $response->assertOk();
        $response->assertSee('Analysed Builders');
        $response->assertSee('Current Success Rate');
        $response->assertSee('Predicted Future Success');
        $response->assertSee('Market Position');
        $response->assertSee('Verification &amp; trust', false);
        $response->assertSee('Service offering');
        $response->assertSee('Completed works');
        $response->assertSee('Responsiveness &amp; leads', false);
        $response->assertSee('Market demand');
        $response->assertSee('Success Summary');
        $response->assertSee('companies');

        $this->assertSame(
            $this->expectedSuccessScore($company),
            $response->viewData('currentScore')
        );
        $this->assertGreaterThanOrEqual(1, $response->viewData('marketPosition')['rank']);
        $this->assertSame(2, $response->viewData('marketPosition')['total']);
    }

    public function test_ranking_page_renders_scores_sorted_and_within_zero_to_one_hundred(): void
    {
        $top = $this->company(null, ['company_name' => 'Top Contractor']);
        $this->listing($top);
        $this->listing($top);
        $this->listing($top);
        $this->project($top);
        $this->project($top);
        $this->inquiry($top, ['status' => 'solved']);
        $this->inquiry($top, ['status' => 'replied']);

        $mid = $this->company(null, ['company_name' => 'Mid Contractor']);
        $this->listing($mid);

        $low = $this->company(null, ['company_name' => 'Low Contractor', 'is_verified' => false]);

        $response = $this->get('/companies/ranking');

        $response->assertOk();
        $response->assertSee('Company Ranking');
        $response->assertSeeInOrder(['Top Contractor', 'Mid Contractor', 'Low Contractor']);

        $companies = $response->viewData('companies');

        $this->assertSame(1, $companies[0]->rank);
        $this->assertSame('top', $companies[0]->tier);
        $this->assertSame('Top Contractor', $companies[0]->company_name);
        $this->assertSame(100, $companies[0]->score);
        $this->assertSame(40, $companies[1]->score);
        $this->assertSame(0, $companies[2]->score);

        foreach ($companies as $company) {
            $this->assertGreaterThanOrEqual(0, $company->score);
            $this->assertLessThanOrEqual(100, $company->score);
        }
    }

    public function test_ranking_page_handles_no_companies(): void
    {
        $response = $this->get('/companies/ranking');

        $response->assertOk();
        $response->assertSee('Company Ranking');
        $this->assertCount(0, $response->viewData('companies'));
        $this->assertSame(0, $response->viewData('verifiedCount'));
    }

    private function expectedSuccessScore(Company $company): int
    {
        // verified 25 + 2 listings (2/5*15=6) + 1 project (1/3*20≈6.67)
        // + 1/1 responsiveness (25) + 1 inquiry demand (1/4*15=3.75) = 66.42 -> 66
        return 66;
    }
}
