@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">{{ $company->company_name }}</h4>
        <div class="text-muted small">
            Company dashboard
            @if (!$company->is_verified)
                · <span class="badge bg-warning text-dark">Pending verification</span>
            @else
                · <span class="badge badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
            @endif
        </div>
    </div>
    <a href="{{ route('company.profile.edit') }}" class="btn btn-outline-primary btn-sm">Edit Profile</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-primary">
            <div class="text-muted small">Total Listings</div>
            <div class="display-6 fw-bold">{{ $listingsCount }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Pending Approval</div>
            <div class="display-6 fw-bold">{{ $pendingListings }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">Portfolio Projects</div>
            <div class="display-6 fw-bold">{{ $projectsCount }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">New Inquiries</div>
            <div class="display-6 fw-bold">{{ $newInquiriesCount }}</div>
        </div>
    </div>
</div>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Recent Inquiries</h6>
        <a href="{{ route('company.inquiries.index') }}" class="small text-decoration-none">View all</a>
    </div>
    <div class="list-group list-group-flush">
        @forelse ($inquiries as $inquiry)
            <a href="{{ route('company.inquiries.show', $inquiry) }}" class="list-group-item list-group-item-action px-0">
                <div class="d-flex justify-content-between">
                    <div class="fw-semibold small">{{ $inquiry->name }}</div>
                    @include('partials.inquiry-status', ['status' => $inquiry->status])
                </div>
                <div class="small text-muted text-truncate">{{ $inquiry->subject ?? $inquiry->message }}</div>
                <div class="small text-muted">{{ $inquiry->created_at->diffForHumans() }}</div>
            </a>
        @empty
            <div class="text-muted py-3">No inquiries yet.</div>
        @endforelse
    </div>
</div>
@endsection