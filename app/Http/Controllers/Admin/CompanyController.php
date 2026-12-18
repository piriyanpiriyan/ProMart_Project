<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Notifications\CompanyVerificationNotification;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::query()
            ->with('category', 'user')
            ->when($request->status === 'pending', fn ($q) => $q->where('is_verified', false))
            ->when($request->status === 'verified', fn ($q) => $q->where('is_verified', true))
            ->when($request->q, fn ($q, $query) => $q->where('company_name', 'like', "%{$query}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'status' => $request->status,
            'query' => $request->q,
        ]);
    }

    public function show(Company $company)
    {
        return view('admin.companies.show', [
            'company' => $company->load('category', 'user', 'listings', 'inquiries'),
        ]);
    }

    public function verify(Company $company)
    {
        $company->update([
            'is_verified' => !$company->is_verified,
            'verified_at' => $company->is_verified ? null : now(),
        ]);

        $company->user?->notify(new CompanyVerificationNotification($company, $company->is_verified));

        return back()->with('success', $company->is_verified
            ? 'Company marked as verified.'
            : 'Company verification revoked.');
    }

    public function toggleActive(Company $company)
    {
        $company->update(['is_active' => !$company->is_active]);

        return back()->with('success', 'Company active status updated.');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return back()->with('success', 'Company deleted.');
    }
}