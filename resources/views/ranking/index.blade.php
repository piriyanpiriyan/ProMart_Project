@extends('layouts.app')

@section('title', 'Company Ranking')

@section('content')
<div class="page-header py-4 bg-white">
    <div class="container">
        <h4 class="mb-1 fw-bold"><i class="bi bi-trophy me-2 text-warning"></i>Company Ranking</h4>
        <p class="text-muted mb-0 small">Analytical comparison of companies by verification, service listings, portfolio, and inquiry responsiveness.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-success">
                <div class="text-muted small">Verified Companies</div>
                <div class="display-6 fw-bold">{{ $verifiedCount }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-info">
                <div class="text-muted small">Avg. Responsiveness</div>
                <div class="display-6 fw-bold">{{ round($averageResponsiveness) }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-primary">
                <div class="text-muted small">Completed Projects</div>
                <div class="display-6 fw-bold">{{ $totalProjects }}</div>
            </div>
        </div>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Company</th>
                        <th>Category</th>
                        <th class="text-center">Verified</th>
                        <th class="text-center">Listings</th>
                        <th class="text-center">Projects</th>
                        <th class="text-center">Responsiveness</th>
                        <th class="text-end">Score</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($companies as $company)
                        <tr class="{{ $company->tier === 'top' ? 'table-warning' : '' }}">
                            <td>
                                @if ($company->rank === 1)
                                    <span class="fs-4"><i class="bi bi-trophy-fill text-warning"></i></span>
                                @elseif ($company->rank === 2)
                                    <span class="fs-4"><i class="bi bi-trophy-fill text-secondary"></i></span>
                                @elseif ($company->rank === 3)
                                    <span class="fs-4"><i class="bi bi-trophy-fill" style="color:#cd7f32;"></i></span>
                                @else
                                    <span class="fw-bold text-muted">#{{ $company->rank }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('marketplace.company', $company->slug) }}" class="text-decoration-none d-flex align-items-center">
                                    <img src="{{ $company->logo_url }}" class="company-logo me-2" alt="">
                                    <span class="fw-semibold text-dark">{{ $company->company_name }}</span>
                                </a>
                            </td>
                            <td class="text-muted small">{{ $company->category->name ?? '-' }}</td>
                            <td class="text-center">
                                @if ($company->is_verified)
                                    <i class="bi bi-patch-check-fill text-success" title="Verified"></i>
                                @else
                                    <i class="bi bi-patch-question text-muted" title="Not verified"></i>
                                @endif
                            </td>
                            <td class="text-center">{{ $company->approved_listings }}</td>
                            <td class="text-center">{{ $company->projects_count }}</td>
                            <td class="text-center">
                                <div class="d-inline-block text-start" style="min-width: 140px;">
                                    <div class="d-flex justify-content-between small">
                                        <span>{{ $company->responsiveness }}%</span>
                                        <span class="text-muted">{{ $company->responsiveness_label }}</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar {{ $company->responsiveness >= 80 ? 'bg-success' : ($company->responsiveness >= 40 ? 'bg-warning' : 'bg-danger') }}"
                                             style="width: {{ max($company->responsiveness, 4) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-primary fs-6">{{ $company->score }}/100</span>
                                <div class="small text-muted mt-1">{{ $company->trust_label }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3 mt-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i>How the score is calculated</h6>
        <div class="row g-2 small text-muted">
            <div class="col-md-3"><i class="bi bi-patch-check me-1 text-success"></i>Verified company: 30 pts</div>
            <div class="col-md-3"><i class="bi bi-wrench-adjustable me-1 text-primary"></i>Approved listings: 10 pts each, up to 20 pts</div>
            <div class="col-md-3"><i class="bi bi-briefcase me-1 text-info"></i>Completed projects: 15 pts each, up to 30 pts</div>
            <div class="col-md-3"><i class="bi bi-chat-dots me-1 text-warning"></i>Responsiveness: up to 20 pts</div>
        </div>
    </div>
</div>
@endsection