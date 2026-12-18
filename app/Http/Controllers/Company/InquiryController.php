<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()->route('dashboard');
        }

        return view('company.inquiries.index', [
            'inquiries' => $company->inquiries()->with('listing', 'user')->latest()->paginate(10),
        ]);
    }

    public function show(Inquiry $inquiry)
    {
        $company = auth()->user()->company;

        if (!$company || $inquiry->company_id !== $company->id) {
            abort(403);
        }

        return view('company.inquiries.show', compact('inquiry'));
    }
}