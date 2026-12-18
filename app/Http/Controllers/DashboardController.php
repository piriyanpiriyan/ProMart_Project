<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Inquiry;
use App\Models\Listing;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'company' => $this->companyDashboard(),
            default => $this->customerDashboard(),
        };
    }

    private function adminDashboard()
    {
        return view('dashboard.admin', [
            'pendingCompanies' => Company::where('is_verified', false)->count(),
            'totalCompanies' => Company::count(),
            'pendingListings' => Listing::where('is_approved', false)->count(),
            'totalListings' => Listing::count(),
            'newInquiries' => Inquiry::where('status', 'new')->count(),
            'totalInquiries' => Inquiry::count(),
            'latestCompanies' => Company::latest()->take(5)->get(),
            'latestInquiries' => Inquiry::with('company')->latest()->take(5)->get(),
        ]);
    }

    private function companyDashboard()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return view('company.onboarding');
        }

        return view('dashboard.company', [
            'company' => $company,
            'listingsCount' => $company->listings()->count(),
            'pendingListings' => $company->listings()->where('is_approved', false)->count(),
            'projectsCount' => $company->projects()->count(),
            'inquiries' => $company->inquiries()->with('listing')->latest()->take(5)->get(),
            'newInquiriesCount' => $company->inquiries()->where('status', 'new')->count(),
            'totalInquiries' => $company->inquiries()->count(),
        ]);
    }

    private function customerDashboard()
    {
        return view('dashboard.customer', [
            'totalCompanies' => Company::where('is_verified', true)->where('is_active', true)->count(),
            'totalListings' => Listing::where('is_approved', true)->where('is_active', true)->count(),
            'myInquiries' => Inquiry::where('user_id', auth()->id())->with('company')->latest()->take(5)->get(),
            'myInquiriesCount' => Inquiry::where('user_id', auth()->id())->count(),
            'categories' => \App\Models\Category::withCount('companies')->get(),
        ]);
    }
}