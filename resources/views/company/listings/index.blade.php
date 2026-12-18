@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Service Listings</h4>
    <a href="{{ route('company.listings.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>New Listing</a>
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
                    <th>Category</th>
                    <th>Price</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($listings as $listing)
                    <tr>
                        <td class="fw-semibold">{{ $listing->title }}</td>
                        <td class="text-muted small">{{ $listing->category->name ?? '-' }}</td>
                        <td class="small">{{ $listing->price_label }}</td>
                        <td class="text-muted small">{{ $listing->location }}</td>
                        <td>
                            @if (!$listing->is_approved)
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif (!$listing->is_active)
                                <span class="badge bg-secondary">Inactive</span>
                            @else
                                <span class="badge badge-verified">Active</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('marketplace.listing', $listing->slug) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('company.listings.edit', $listing) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('company.listings.toggle', $listing) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning" title="Toggle active"><i class="bi bi-{{ $listing->is_active ? 'pause' : 'play' }}"></i></button>
                            </form>
                            <form action="{{ route('company.listings.destroy', $listing) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this listing?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            You have no listings yet. <a href="{{ route('company.listings.create') }}">Create your first service listing.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection