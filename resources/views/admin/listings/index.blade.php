@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Manage Listings</h4>
    <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="window.location=this.value">
        <option value="{{ route('admin.listings.index') }}">All</option>
        <option value="{{ route('admin.listings.index', ['status' => 'pending']) }}" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="{{ route('admin.listings.index', ['status' => 'approved']) }}" {{ $status === 'approved' ? 'selected' : '' }}>Approved</option>
    </select>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Company</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listings as $listing)
                    <tr>
                        <td class="fw-semibold small">{{ $listing->title }}</td>
                        <td class="text-muted small">{{ $listing->company->company_name ?? '-' }}</td>
                        <td class="text-muted small">{{ $listing->category->name ?? '-' }}</td>
                        <td class="text-muted small">{{ $listing->price_label }}</td>
                        <td>
                            @if (!$listing->is_approved)
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge badge-verified">Approved</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('marketplace.listing', $listing->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <form action="{{ route('admin.listings.approve', $listing) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $listing->is_approved ? 'warning' : 'success' }}">{{ $listing->is_approved ? 'Unapprove' : 'Approve' }}</button>
                            </form>
                            <form action="{{ route('admin.listings.destroy', $listing) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this listing?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No listings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection