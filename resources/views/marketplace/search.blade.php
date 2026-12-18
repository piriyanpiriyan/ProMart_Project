@extends('layouts.app')

@section('title', 'Find Companies')

@section('content')
<div class="page-header py-4">
    <div class="container">
        <h4 class="mb-1 fw-bold">Find Construction & Engineering Companies</h4>
        <p class="text-muted mb-0 small">Search verified service providers across Sri Lanka.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card p-3">
                <form method="GET" action="{{ route('marketplace.search') }}">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="{{ $query }}" placeholder="Keyword...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">City</label>
                        <select name="city" class="form-select form-select-sm">
                            <option value="">All Cities</option>
                            @foreach ($cities as $c)
                                <option value="{{ $c }}" {{ $city === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Sort by</label>
                        <select name="sort" class="form-select form-select-sm">
                            <option value="">Most Recent</option>
                            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name A–Z</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100 btn-sm" type="submit"><i class="bi bi-search me-1"></i>Search</button>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-muted small">{{ $companies->total() }} companies found</div>
            </div>

            <div class="row g-4">
                @forelse ($companies as $company)
                    <div class="col-md-6">
                        <a href="{{ route('marketplace.company', $company->slug) }}" class="text-decoration-none">
                            <div class="card h-100 p-3">
                                <div class="d-flex align-items-center mb-2">
                                    <img src="{{ $company->logo_url }}" class="company-logo me-3" alt="{{ $company->company_name }}">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $company->company_name }}</div>
                                        <div class="small text-muted">
                                            <i class="bi bi-tag me-1"></i>{{ $company->category->name ?? 'General' }}
                                        </div>
                                        <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $company->city }}</div>
                                    </div>
                                </div>
                                <p class="small text-muted mb-2">{{ Str::limit($company->description, 100) }}</p>
                                <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                    @if ($company->is_verified)
                                        <span class="badge badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                                    @endif
                                    <span class="badge bg-light text-secondary">{{ $company->approvedListings->count() }} services</span>
                                </div>
                                @include('partials.trust-score', ['company' => $company])
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="bi bi-inbox display-4 d-block mb-3"></i>
                        No companies match your search.
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $companies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection