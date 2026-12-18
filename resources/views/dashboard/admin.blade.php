@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Admin Dashboard</h4>
        <div class="text-muted small">Overview of platform activity</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 border-start border-4 border-warning">
            <div class="text-muted small">Pending Company Verifications</div>
            <div class="display-6 fw-bold">{{ $pendingCompanies }}</div>
            <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}" class="small text-decoration-none">Review <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 border-start border-4 border-info">
            <div class="text-muted small">Total Companies</div>
            <div class="display-6 fw-bold">{{ $totalCompanies }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 border-start border-4 border-danger">
            <div class="text-muted small">Pending Listings</div>
            <div class="display-6 fw-bold">{{ $pendingListings }}</div>
            <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}" class="small text-decoration-none">Review <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 border-start border-4 border-success">
            <div class="text-muted small">New Inquiries</div>
            <div class="display-6 fw-bold">{{ $newInquiries }}</div>
            <a href="{{ route('admin.inquiries.index') }}" class="small text-decoration-none">View <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Latest Company Registrations</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>City</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestCompanies as $c)
                            <tr>
                                <td><a href="{{ route('admin.companies.show', $c) }}" class="text-decoration-none">{{ $c->company_name }}</a></td>
                                <td class="text-muted">{{ $c->city }}</td>
                                <td>
                                    @if ($c->is_verified)
                                        <span class="badge badge-verified">Verified</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Latest Inquiries</h6>
            <div class="list-group list-group-flush">
                @foreach ($latestInquiries as $inquiry)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <div class="small fw-semibold">{{ $inquiry->name }}</div>
                            <span class="badge bg-light text-secondary">{{ $inquiry->company->company_name ?? '' }}</span>
                        </div>
                        @if ($inquiry->phone)
                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $inquiry->phone }}</div>
                        @endif
                        <div class="small text-muted text-truncate">{{ $inquiry->subject ?? $inquiry->message }}</div>
                        <div class="small text-muted">{{ $inquiry->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection