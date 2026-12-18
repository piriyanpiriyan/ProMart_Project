<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;

class InquiryController extends Controller
{
    public function index()
    {
        return view('admin.inquiries.index', [
            'inquiries' => Inquiry::with('company', 'listing')->latest()->paginate(10),
        ]);
    }
}