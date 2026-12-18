@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">{{ $company->company_name }}</h4>
    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $company->logo_url }}" class="company-logo-lg" alt="">
                <div>
                    <div class="fw-bold">{{ $company->company_name }}</div>
                    <div class="small text-muted">{{ $company->category->name ?? 'No category' }}</div>
                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $company->city }}</div>
                </div>
            </div>

            <div class="small mb-2">
                <div class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $company->user->email }}</div>
                <div class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $company->phone }}</div>
                @if ($company->website)
                    <div class="mb-1"><i class="bi bi-globe me-2"></i>{{ $company->website }}</div>
                @endif
                @if ($company->registration_no)
                    <div class="mb-1"><i class="bi bi-file-text me-2"></i>{{ $company->registration_no }}</div>
                @endif
                <div class="mb-1"><i class="bi bi-geo me-2"></i>{{ $company->address }}</div>
            </div>

            <hr>
            <h6 class="fw-bold mb-2">Verification</h6>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.companies.verify', $company) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm btn-{{ $company->is_verified ? 'warning' : 'success' }}">
                        {{ $company->is_verified ? 'Revoke Verification' : 'Approve / Verify' }}
                    </button>
                </form>
                <form action="{{ route('admin.companies.toggle', $company) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm btn-outline-secondary">{{ $company->is_active ? 'Deactivate' : 'Activate' }}</button>
                </form>
            </div>
            <div class="mt-3">
                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Permanently delete this company?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100">Delete Company</button>
                </form>
            </div>
        </div>

        <div class="card p-4 mt-4">
            <h6 class="fw-bold mb-3">Inquiries Received</h6>
            <div class="list-group list-group-flush">
                @forelse ($company->inquiries->take(5) as $inquiry)
                    <div class="list-group-item px-0">
                        <div class="small fw-semibold">{{ $inquiry->name }}</div>
                        <div class="small text-muted text-truncate">{{ $inquiry->message }}</div>
                        <span class="badge bg-light text-secondary">{{ $inquiry->status }}</span>
                    </div>
                @empty
                    <div class="text-muted small">No inquiries yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h6 class="fw-bold mb-3">Company Description</h6>
            <p class="text-muted">{{ $company->description }}</p>
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Listings</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($company->listings as $listing)
                            <tr>
                                <td class="small fw-semibold">{{ $listing->title }}</td>
                                <td class="small text-muted">{{ $listing->price_label }}</td>
                                <td>
                                    @if (!$listing->is_approved)
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge badge-verified">Approved</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.listings.approve', $listing) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-{{ $listing->is_approved ? 'warning' : 'success' }}">{{ $listing->is_approved ? 'Unapprove' : 'Approve' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No listings.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection