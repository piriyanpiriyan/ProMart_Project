@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 mb-3">Find Trusted Construction & Engineering Experts</h1>
                <p class="lead mb-4">Connect with verified contractors, engineers, suppliers, and construction companies across Sri Lanka — all in one central marketplace.</p>
                <form action="{{ route('marketplace.search') }}" method="GET" class="search-box d-flex gap-2">
                    <input type="text" name="q" class="form-control form-control-lg" placeholder="Search companies, services, or cities..." value="{{ request('q') }}">
                    <button class="btn btn-warning btn-lg text-dark fw-semibold" type="submit">
                        <i class="bi bi-search me-1"></i>Search
                    </button>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="display-6 fw-bold text-warning">{{ $stats['companies'] }}+</div>
                            <div class="small">Companies</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="display-6 fw-bold text-warning">{{ $stats['listings'] }}+</div>
                            <div class="small">Services</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <div class="display-6 fw-bold text-warning">{{ $stats['categories'] }}</div>
                            <div class="small">Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <h2 class="section-title mb-4"><i class="bi bi-grid me-2"></i>Browse by Category</h2>
    <div class="row g-3">
        @forelse ($categories as $category)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('marketplace.search', ['category' => $category->id]) }}" class="text-decoration-none">
                    <div class="card h-100 p-3 text-center">
                        <div class="stat-icon text-primary mb-2"><i class="bi bi-{{ $category->icon ?? 'box' }}"></i></div>
                        <div class="fw-semibold text-dark">{{ $category->name }}</div>
                        <div class="small text-muted">{{ $category->companies_count }} companies</div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-muted">No categories yet.</div>
        @endforelse
    </div>
</div>

@if ($featuredCompanies->isNotEmpty())
<div class="container pb-5">
    <h2 class="section-title mb-4"><i class="bi bi-star me-2"></i>Featured Companies</h2>
    <div class="row g-4">
        @foreach ($featuredCompanies as $company)
            <div class="col-md-6 col-lg-3">
                <a href="{{ route('marketplace.company', $company->slug) }}" class="text-decoration-none">
                    <div class="card h-100 p-3">
                        <div class="d-flex align-items-center mb-2">
                            <img src="{{ $company->logo_url }}" class="company-logo me-2" alt="{{ $company->company_name }}">
                            <div>
                                <div class="fw-bold text-dark">{{ $company->company_name }}</div>
                                <div class="small text-muted">{{ $company->category->name ?? 'General' }}</div>
                            </div>
                        </div>
                        <div class="small text-muted mb-2"><i class="bi bi-geo-alt me-1"></i>{{ $company->city }}</div>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @if ($company->is_verified)
                                <span class="badge badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                            @endif
                        </div>
                        @include('partials.trust-score', ['company' => $company])
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endif

@if ($featuredListings->isNotEmpty())
<div class="bg-white py-5">
    <div class="container">
        <h2 class="section-title mb-4"><i class="bi bi-wrench-adjustable me-2"></i>Latest Services</h2>
        <div class="row g-4">
            @foreach ($featuredListings as $listing)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('marketplace.listing', $listing->slug) }}" class="text-decoration-none">
                        <div class="card h-100 p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="fw-semibold text-dark">{{ $listing->title }}</div>
                                <span class="badge bg-light text-secondary">{{ $listing->category->name ?? '' }}</span>
                            </div>
                            <div class="small text-muted mb-2"><i class="bi bi-building me-1"></i>{{ $listing->company->company_name ?? '' }}</div>
                            <p class="small text-muted mb-2 text-truncate">{{ $listing->description }}</p>
                            <div class="price-tag">{{ $listing->price_label }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@guest
<div class="container py-5 text-center">
    <h3 class="section-title mb-3">Are you a construction business?</h3>
    <p class="text-muted mb-4">Register your company and start reaching local customers today.</p>
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Register Your Business</a>
</div>
@endif
@endsection