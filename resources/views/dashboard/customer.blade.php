@extends('layouts.dashboard')

@section('dashboard-content')
<div class="mb-4">
    <h4 class="mb-0 fw-bold">Welcome back, {{ auth()->user()->name }}!</h4>
    <div class="text-muted small">Find and connect with trusted construction professionals.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Verified Companies</div>
            <div class="display-6 fw-bold">{{ $totalCompanies }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">Available Services</div>
            <div class="display-6 fw-bold">{{ $totalListings }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">My Inquiries</div>
            <div class="display-6 fw-bold">{{ $myInquiriesCount }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Browse by Category</h6>
            <div class="row g-3">
                @forelse ($categories as $category)
                    <div class="col-6">
                        <a href="{{ route('marketplace.search', ['category' => $category->id]) }}" class="text-decoration-none">
                            <div class="border rounded-3 p-3 text-center">
                                <div class="fs-4 text-primary"><i class="bi bi-{{ $category->icon ?? 'box' }}"></i></div>
                                <div class="fw-semibold small text-dark">{{ $category->name }}</div>
                                <div class="small text-muted">{{ $category->companies_count }} companies</div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-muted">No categories yet.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">My Recent Inquiries</h6>
            <div class="list-group list-group-flush">
                @forelse ($myInquiries as $inquiry)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <div class="small fw-semibold">{{ $inquiry->company->company_name ?? 'Company' }}</div>
                            @include('partials.inquiry-status', ['status' => $inquiry->status])
                        </div>
                        <div class="small text-muted text-truncate">{{ $inquiry->subject ?? $inquiry->message }}</div>
                        <div class="small text-muted">{{ $inquiry->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="text-muted py-3">You haven't sent any inquiries yet.</div>
                @endforelse
            </div>
            <a href="{{ route('marketplace.search') }}" class="btn btn-primary btn-sm mt-3">Find Companies</a>
        </div>
    </div>
</div>
@endsection