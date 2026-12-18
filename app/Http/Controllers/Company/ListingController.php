<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListingController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()->route('dashboard');
        }

        return view('company.listings.index', [
            'listings' => $company->listings()->with('category')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()->route('dashboard');
        }

        return view('company.listings.create', [
            'categories' => Category::all(),
            'company' => $company,
        ]);
    }

    public function store(Request $request)
    {
        $company = auth()->user()->company;

        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_type' => ['required', 'in:fixed,per_hour,per_project,negotiable'],
            'location' => ['required', 'string', 'max:255'],
        ]);

        $company->listings()->create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::random(5),
            'description' => $data['description'],
            'price' => $data['price'] ?? null,
            'price_type' => $data['price_type'],
            'location' => $data['location'],
        ]);

        return redirect()->route('company.listings.index')
            ->with('success', 'Service listing created and submitted for admin approval.');
    }

    public function edit(Listing $listing)
    {
        $this->authorizeCompany($listing);

        return view('company.listings.edit', [
            'listing' => $listing,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeCompany($listing);

        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_type' => ['required', 'in:fixed,per_hour,per_project,negotiable'],
            'location' => ['required', 'string', 'max:255'],
        ]);

        $listing->update($data);

        return redirect()->route('company.listings.index')
            ->with('success', 'Listing updated successfully.');
    }

    public function toggleActive(Listing $listing)
    {
        $this->authorizeCompany($listing);

        $listing->update(['is_active' => !$listing->is_active]);

        return back()->with('success', 'Listing status updated.');
    }

    public function destroy(Listing $listing)
    {
        $this->authorizeCompany($listing);

        $listing->delete();

        return back()->with('success', 'Listing deleted.');
    }

    private function authorizeCompany(Listing $listing): void
    {
        $company = auth()->user()->company;

        if (!$company || $listing->company_id !== $company->id) {
            abort(403);
        }
    }
}