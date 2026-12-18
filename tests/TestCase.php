<?php

namespace Tests;

use App\Models\Category;
use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Listing;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function user(string $role = 'customer', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role) . ' ' . Str::random(4),
            'email' => $role . '-' . Str::lower(Str::random(10)) . '@example.test',
            'password' => 'password',
            'role' => $role,
            'phone' => '0771111111',
        ], $overrides));
    }

    protected function category(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Category ' . Str::random(5),
            'slug' => 'category-' . Str::lower(Str::random(8)),
            'icon' => 'building',
            'description' => 'Test category',
        ], $overrides));
    }

    protected function company(?User $user = null, array $overrides = []): Company
    {
        $user ??= $this->user('company');
        $categoryId = $overrides['category_id'] ?? $this->category()->id;
        unset($overrides['category_id']);

        $name = $overrides['company_name'] ?? 'Test Builders ' . Str::random(5);
        $slug = $overrides['slug'] ?? Str::slug($name) . '-' . Str::lower(Str::random(4));
        unset($overrides['company_name'], $overrides['slug']);

        return Company::create(array_merge([
            'user_id' => $user->id,
            'category_id' => $categoryId,
            'company_name' => $name,
            'slug' => $slug,
            'description' => 'A reliable test company.',
            'phone' => '0771234567',
            'address' => '10 Main Street',
            'city' => 'Colombo',
            'is_verified' => true,
            'is_active' => true,
        ], $overrides));
    }

    protected function listing(Company $company, array $overrides = []): Listing
    {
        $title = $overrides['title'] ?? 'Service ' . Str::random(5);
        $slug = $overrides['slug'] ?? Str::slug($title) . '-' . Str::lower(Str::random(5));
        unset($overrides['title'], $overrides['slug']);

        return Listing::create(array_merge([
            'company_id' => $company->id,
            'category_id' => $company->category_id,
            'title' => $title,
            'slug' => $slug,
            'description' => 'A test service listing.',
            'price' => 1000,
            'price_type' => 'fixed',
            'location' => 'Colombo',
            'is_approved' => true,
            'is_active' => true,
        ], $overrides));
    }

    protected function project(Company $company, array $overrides = []): Project
    {
        return Project::create(array_merge([
            'company_id' => $company->id,
            'title' => 'Project ' . Str::random(5),
            'description' => 'A completed project.',
            'location' => 'Colombo',
            'completed_at' => now()->subMonth(),
        ], $overrides));
    }

    protected function inquiry(Company $company, array $overrides = []): Inquiry
    {
        return Inquiry::create(array_merge([
            'company_id' => $company->id,
            'name' => 'Customer Name',
            'email' => 'customer@example.test',
            'phone' => '0777654321',
            'subject' => 'Need a quote',
            'message' => 'Please send me a quote for my project.',
            'status' => 'new',
        ], $overrides));
    }
}
