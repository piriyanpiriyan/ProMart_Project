@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Manage Companies</h4>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search company..." value="{{ $query }}">
        <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="verified" {{ $status === 'verified' ? 'selected' : '' }}>Verified</option>
        </select>
        <button class="btn btn-primary btn-sm">Search</button>
    </form>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Category</th>
                    <th>City</th>
                    <th>Listings</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                    <tr>
                        <td>
                            <a href="{{ route('admin.companies.show', $company) }}" class="fw-semibold text-decoration-none">{{ $company->company_name }}</a>
                        </td>
                        <td class="text-muted small">{{ $company->category->name ?? '-' }}</td>
                        <td class="text-muted small">{{ $company->city }}</td>
                        <td class="text-muted small">{{ $company->listings->count() }}</td>
                        <td>
                            @if ($company->is_verified)
                                <span class="badge badge-verified">Verified</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                            @if (!$company->is_active)
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.companies.verify', $company) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $company->is_verified ? 'warning' : 'success' }}">{{ $company->is_verified ? 'Unverify' : 'Verify' }}</button>
                            </form>
                            <form action="{{ route('admin.companies.toggle', $company) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary">{{ $company->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                            <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this company and all its data?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No companies found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection