<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\ListingApprovalNotification;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = Listing::query()
            ->with('company', 'category')
            ->when($request->status === 'pending', fn ($q) => $q->where('is_approved', false))
            ->when($request->status === 'approved', fn ($q) => $q->where('is_approved', true))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.listings.index', [
            'listings' => $listings,
            'status' => $request->status,
        ]);
    }

    public function approve(Listing $listing)
    {
        $listing->update(['is_approved' => !$listing->is_approved]);

        $listing->company?->user?->notify(new ListingApprovalNotification($listing, $listing->is_approved));

        return back()->with('success', 'Listing approval status updated.');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();

        return back()->with('success', 'Listing deleted.');
    }
}