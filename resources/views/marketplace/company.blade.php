@extends('layouts.app')

@section('title', $company->company_name)

@section('content')
<div class="page-header py-4 bg-white">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $company->logo_url }}" class="company-logo-lg" alt="{{ $company->company_name }}">
            <div>
                <h4 class="mb-1 fw-bold">{{ $company->company_name }}</h4>
                <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                    @if ($company->is_verified)
                        <span class="badge badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                    @endif
                    <span class="badge bg-light text-secondary">{{ $company->category->name ?? 'General' }}</span>
                    <span><i class="bi bi-geo-alt me-1"></i>{{ $company->city }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3">About Us</h5>
                <p class="text-muted">{{ $company->description }}</p>

                <hr>
                <h5 class="fw-bold mb-3">Contact Information</h5>
                <div class="row g-2 small">
                    <div class="col-sm-6"><i class="bi bi-telephone me-2 text-primary"></i>{{ $company->phone }}</div>
                    @if ($company->website)
                        @php($websiteUrl = \Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website)
                        <div class="col-sm-6"><i class="bi bi-globe me-2 text-primary"></i><a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">{{ $company->website }}</a></div>
                    @endif
                    @if ($company->address)
                        <div class="col-sm-6"><i class="bi bi-geo me-2 text-primary"></i>{{ $company->address }}</div>
                    @endif
                    @if ($company->registration_no)
                        <div class="col-sm-6"><i class="bi bi-file-text me-2 text-primary"></i>Reg: {{ $company->registration_no }}</div>
                    @endif
                </div>
            </div>

            @if ($company->approvedListings->isNotEmpty())
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-wrench-adjustable me-2"></i>Services & Listings ({{ $company->approvedListings->count() }})</h5>
                <div class="row g-3">
                    @foreach ($company->approvedListings as $listing)
                        <div class="col-md-6">
                            <a href="{{ route('marketplace.listing', $listing->slug) }}" class="text-decoration-none">
                                <div class="border rounded-3 p-3 h-100">
                                    <div class="fw-semibold text-dark mb-1">{{ $listing->title }}</div>
                                    <p class="small text-muted mb-2">{{ Str::limit($listing->description, 80) }}</p>
                                    <div class="price-tag small">{{ $listing->price_label }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if ($company->projects->isNotEmpty())
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-briefcase me-2"></i>Project Portfolio</h5>
                <div class="row g-3">
                    @foreach ($company->projects as $project)
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">
                                @if ($project->photos->isNotEmpty())
                                    <div class="mb-2 position-relative">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}">
                                            <img src="{{ $project->photos->first()->url }}" class="img-fluid rounded w-100" style="height:160px;object-fit:cover;" alt="{{ $project->title }}">
                                            <span class="position-absolute bottom-0 end-0 badge bg-dark bg-opacity-75 m-2">
                                                <i class="bi bi-images me-1"></i>{{ $project->photos->count() }}
                                            </span>
                                        </a>
                                    </div>
                                @endif
                                <div class="fw-semibold mb-1">{{ $project->title }}</div>
                                <p class="small text-muted mb-2">{{ Str::limit($project->description, 80) }}</p>
                                <div class="small text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $project->location ?? '-' }}
                                    @if ($project->completed_at)
                                        · {{ $project->completed_at->format('M Y') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card p-4 position-sticky" style="top: 90px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-shield-check me-1"></i>Company Trust</h5>
                @include('partials.trust-score', ['company' => $company])
                <a href="{{ route('companies.success.show', $company->id) }}" class="btn btn-outline-success w-100 btn-sm mt-3">
                    <i class="bi bi-bar-chart-line me-1"></i>View Success Analysis
                </a>
                <hr>
                <h5 class="fw-bold mb-3">Send an Inquiry</h5>
                @auth
                    <p class="small text-muted mb-3">Fill out the form below and {{ $company->company_name }} will get back to you.</p>
                    <form method="POST" action="{{ route('inquiries.store') }}">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $company->id }}">
                        <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                        <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Subject</label>
                            <input type="text" name="subject" class="form-control form-control-sm" placeholder="Project enquiry">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-sm" value="{{ auth()->user()->phone }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Message</label>
                            <textarea name="message" class="form-control form-control-sm" rows="4" required placeholder="Describe your project or requirements..."></textarea>
                        </div>
                        <button class="btn btn-primary w-100 btn-sm">Send Inquiry</button>
                    </form>
                @else
                    <p class="small text-muted">Please <a href="{{ route('login') }}">login</a> to send an inquiry to this company.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary w-100 btn-sm">Create Account</a>
                @endauth
            </div>
        </div>
    </div>
</div>

@foreach ($company->projects as $project)
    @if ($project->photos->isNotEmpty())
    <div class="modal fade" id="projectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">{{ $project->title }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="carousel{{ $project->id }}" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner">
                            @foreach ($project->photos as $index => $photo)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ $photo->url }}" class="d-block w-100" style="max-height:70vh;object-fit:contain;" alt="{{ $project->title }}">
                                </div>
                            @endforeach
                        </div>
                        @if ($project->photos->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{ $project->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" style="filter:invert(1);"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carousel{{ $project->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" style="filter:invert(1);"></span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection