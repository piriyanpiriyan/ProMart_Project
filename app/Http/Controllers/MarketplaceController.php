<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Listing;

class MarketplaceController extends Controller
{
    public function showCompany(string $slug)
    {
        $company = Company::where('slug', $slug)
            ->where('is_verified', true)
            ->where('is_active', true)
            ->with(['category', 'approvedListings', 'projects' => function ($q) {
                $q->with('photos');
            }])
            ->firstOrFail();

        return view('marketplace.company', compact('company'));
    }

    public function showListing(string $slug)
    {
        $listing = Listing::where('slug', $slug)
            ->where('is_approved', true)
            ->where('is_active', true)
            ->whereHas('company', function ($q) {
                $q->where('is_verified', true)->where('is_active', true);
            })
            ->with(['company', 'category'])
            ->firstOrFail();

        $related = Listing::where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->where('is_approved', true)
            ->where('is_active', true)
            ->whereHas('company', function ($q) {
                $q->where('is_verified', true)->where('is_active', true);
            })
            ->with('company')
            ->take(3)
            ->get();

        return view('marketplace.listing', compact('listing', 'related'));
    }
}
