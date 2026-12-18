<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyProfileController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'registration_no' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $slug = Str::slug($data['company_name']) . '-' . Str::random(4);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $company = auth()->user()->company;

        if ($company) {
            $company->update(array_merge($data, ['slug' => $company->slug]));
        } else {
            $company = auth()->user()->company()->create([
                'user_id' => auth()->id(),
                'slug' => $slug,
                'company_name' => $data['company_name'],
                'category_id' => $data['category_id'],
                'description' => $data['description'],
                'registration_no' => $data['registration_no'] ?? null,
                'phone' => $data['phone'],
                'website' => $data['website'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'],
                'logo' => $data['logo'] ?? null,
            ]);

            auth()->user()->setRelation('company', $company);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Your company profile has been saved. It is pending admin verification.');
    }

    public function edit()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()->route('dashboard');
        }

        return view('company.profile', [
            'company' => $company,
            'categories' => Category::all(),
        ]);
    }

    public function update(Request $request)
    {
        $company = auth()->user()->company;

        if (!$company) {
            abort(403);
        }

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'registration_no' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($data);

        return back()->with('success', 'Company profile updated successfully.');
    }
}