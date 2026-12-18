<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        $publicCompanies = fn ($q) => $q->where('is_verified', true)->where('is_active', true);

        return view('home', [
            'categories' => Category::withCount(['companies' => $publicCompanies])->get(),
            'featuredCompanies' => Company::where('is_verified', true)
                ->where('is_active', true)
                ->with('category', 'approvedListings')
                ->withCount(['projects as projects_count', 'inquiries as inquiries', 'inquiries as handled' => function ($q) {
                    $q->whereIn('status', ['replied', 'solved', 'closed']);
                }])
                ->latest()
                ->take(8)
                ->get(),
            'featuredListings' => Listing::where('is_approved', true)
                ->where('is_active', true)
                ->whereHas('company', $publicCompanies)
                ->with('company', 'category')
                ->latest()
                ->take(6)
                ->get(),
            'stats' => [
                'companies' => Company::where('is_verified', true)->where('is_active', true)->count(),
                'listings' => Listing::where('is_approved', true)->where('is_active', true)
                    ->whereHas('company', $publicCompanies)
                    ->count(),
                'categories' => Category::count(),
            ],
        ]);
    }

    public function search()
    {
        $query = request('q');
        $categoryId = request('category');
        $city = request('city');

        $companies = Company::query()
            ->where('is_verified', true)
            ->where('is_active', true)
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('company_name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->orWhere('city', 'like', "%{$query}%")
                        ->orWhereHas('approvedListings', function ($listings) use ($query) {
                            $listings->where('title', 'like', "%{$query}%")
                                ->orWhere('description', 'like', "%{$query}%");
                        });
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($city, fn ($q) => $q->where('city', 'like', "%{$city}%"))
            ->with('category', 'approvedListings')
            ->withCount(['projects as projects_count', 'inquiries as inquiries', 'inquiries as handled' => function ($q) {
                $q->whereIn('status', ['replied', 'solved', 'closed']);
            }])
            ->when(
                request('sort') === 'name',
                fn ($q) => $q->orderBy('company_name'),
                fn ($q) => $q->orderByDesc('is_verified')->latest()
            )
            ->paginate(9)
            ->withQueryString();

        return view('marketplace.search', [
            'companies' => $companies,
            'categories' => Category::all(),
            'selectedCategory' => $categoryId,
            'cities' => Company::where('is_verified', true)
                ->where('is_active', true)
                ->whereNotNull('city')
                ->distinct()
                ->pluck('city')
                ->sort()
                ->values(),
            'query' => $query,
            'city' => $city,
        ]);
    }
}