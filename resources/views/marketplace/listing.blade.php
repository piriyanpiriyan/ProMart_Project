@extends('layouts.app')

@section('title', $listing->title)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('marketplace.search') }}">Marketplace</a></li>
            <li class="breadcrumb-item"><a href="{{ route('marketplace.company', $listing->company->slug) }}">{{ $listing->company->company_name }}</a></li>
            <li class="breadcrumb-item active">{{ $listing->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 class="fw-bold mb-0">{{ $listing->title }}</h4>
                    <span class="badge bg-light text-secondary">{{ $listing->category->name ?? '' }}</span>
                </div>
                <div class="price-tag mb-3">{{ $listing->price_label }}</div>
                <div class="small text-muted mb-3">
                    <i class="bi bi-geo-alt me-1"></i>{{ $listing->location ?? 'Location not specified' }}
                </div>
                <hr>
                <h6 class="fw-bold">Service Details</h6>
                <p class="text-muted">{{ $listing->description }}</p>
            </div>

            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">About the Company</h6>
                <a href="{{ route('marketplace.company', $listing->company->slug) }}" class="text-decoration-none d-flex align-items-center mb-3">
                    <img src="{{ $listing->company->logo_url }}" class="company-logo me-3" alt="">
                    <div>
                        <div class="fw-semibold text-dark">{{ $listing->company->company_name }}</div>
                        <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $listing->company->city }}</div>
                    </div>
                </a>
                <a href="{{ route('marketplace.company', $listing->company->slug) }}" class="btn btn-outline-primary btn-sm">View Full Profile</a>
            </div>

            @if ($related->isNotEmpty())
            <div class="card p-4">
                <h6 class="fw-bold mb-3">Related Services</h6>
                <div class="row g-3">
                    @foreach ($related as $rel)
                        <div class="col-md-4">
                            <a href="{{ route('marketplace.listing', $rel->slug) }}" class="text-decoration-none">
                                <div class="border rounded-3 p-3 h-100">
                                    <div class="fw-semibold small text-dark mb-1">{{ Str::limit($rel->title, 40) }}</div>
                                    <div class="small text-muted">{{ $rel->company->company_name }}</div>
                                    <div class="price-tag small">{{ $rel->price_label }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card p-4 position-sticky" style="top: 90px;">
                <h5 class="fw-bold mb-3">Request this Service</h5>
                @auth
                    <form method="POST" action="{{ route('inquiries.store') }}">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $listing->company_id }}">
                        <input type="hidden" name="listing_id" value="{{ $listing->id }}">
                        <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                        <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Subject</label>
                            <input type="text" name="subject" class="form-control form-control-sm" value="{{ $listing->title }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ auth()->user()->phone }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Message</label>
                            <textarea name="message" class="form-control form-control-sm" rows="4" required placeholder="Tell the company about your project..."></textarea>
                        </div>
                        <button class="btn btn-primary w-100 btn-sm">Send Inquiry</button>
                    </form>
                @else
                    <p class="small text-muted">Please <a href="{{ route('login') }}">login</a> to send an inquiry about this service.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary w-100 btn-sm">Create Account</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection