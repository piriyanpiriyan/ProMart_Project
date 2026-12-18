@extends('layouts.app')

@section('title', 'Company Success Analysis')

@section('content')
<div class="page-header py-4 bg-white">
    <div class="container">
        <h4 class="mb-1 fw-bold"><i class="bi bi-graph-up-arrow me-2 text-success"></i>Company Success Analysis</h4>
        <p class="text-muted mb-0 small">Success rate of each company based on their completed works, market demand, responsiveness, and predicted future success.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-success">
                <div class="text-muted small">Average Current Success</div>
                <div class="display-6 fw-bold">{{ $avgCurrent }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-primary">
                <div class="text-muted small">Average Predicted Future</div>
                <div class="display-6 fw-bold">{{ $avgFuture }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-warning">
                <div class="text-muted small">Top Performer Future</div>
                @if ($topPerformers->isNotEmpty())
                    <div class="display-6 fw-bold">{{ $topPerformers->first()->futureScore }}%</div>
                    <div class="small text-muted">{{ $topPerformers->first()->company_name }}</div>
                @else
                    <div class="display-6 fw-bold">—</div>
                    <div class="small text-muted">No companies yet</div>
                @endif
            </div>
        </div>
    </div>

    @if ($topPerformers->isNotEmpty())
    <div class="card p-4 mb-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart me-2"></i>Future Success Projection — All Companies</h6>
        @php
            $max = $topPerformers->first()->futureScore;
            $barMax = $max > 0 ? $max : 1;
            $colors = ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1', '#fd7e14', '#20c997', '#d63384', '#198038', '#0d6efd', '#ffc107', '#dc3545'];
        @endphp
        <div class="d-flex align-items-end gap-2" style="height:220px;">
            @foreach ($companies as $i => $company)
                <div class="d-flex flex-column align-items-center flex-fill h-100 justify-content-end">
                    <div class="small fw-bold text-success mb-1">{{ $company->futureScore }}%</div>
                    <div class="rounded-top w-100" style="height:{{ max(($company->futureScore / $barMax) * 160, 6) }}px;background:{{ $colors[$i % count($colors)] }};" title="{{ $company->company_name }} — future {{ $company->futureScore }}%"></div>
                    <div class="small text-muted text-center mt-1 text-truncate" style="max-width:70px;">
                        <a href="{{ route('companies.success.show', $company) }}" class="text-decoration-none">{{ $company->company_name }}</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="small text-muted mt-2">Future success projection (0–100) by company.</div>
    </div>
    @endif

    <div class="card p-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-data me-2"></i>Company Success Breakdown</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Current Success</th>
                        <th>Future Success</th>
                        <th>Trend</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($companies as $company)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('marketplace.company', $company->slug) }}" class="text-decoration-none d-flex align-items-center">
                                    <img src="{{ $company->logo_url }}" class="company-logo me-2" alt="">
                                    <span class="fw-semibold text-dark">{{ $company->company_name }}</span>
                                </a>
                            </td>
                            <td style="min-width:150px;">
                                <div class="d-flex justify-content-between small">
                                    <span>{{ $company->currentScore }}%</span>
                                </div>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar {{ $company->currentScore >= 60 ? 'bg-success' : ($company->currentScore >= 40 ? 'bg-warning' : 'bg-danger') }}" style="width:{{ $company->currentScore }}%"></div>
                                </div>
                            </td>
                            <td style="min-width:150px;">
                                <div class="d-flex justify-content-between small">
                                    <span>{{ $company->futureScore }}%</span>
                                </div>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-primary" style="width:{{ $company->futureScore }}%"></div>
                                </div>
                            </td>
                            <td>
                                @if ($company->futureScore > $company->currentScore)
                                    <span class="badge bg-success"><i class="bi bi-arrow-up-right me-1"></i>+{{ $company->futureScore - $company->currentScore }} growth</span>
                                @elseif ($company->futureScore < $company->currentScore)
                                    <span class="badge bg-danger"><i class="bi bi-arrow-down-right me-1"></i>{{ $company->futureScore - $company->currentScore }}</span>
                                @else
                                    <span class="badge bg-secondary">Stable</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('companies.success.show', $company) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-graph-up me-1"></i>Analyze</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-3 mt-4">
        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i>How success is measured</h6>
        <div class="row g-2 small text-muted">
            <div class="col-md-3"><i class="bi bi-patch-check me-1 text-success"></i>Verification & trust: 25 pts</div>
            <div class="col-md-3"><i class="bi bi-wrench-adjustable me-1 text-primary"></i>Service offering: 15 pts</div>
            <div class="col-md-3"><i class="bi bi-briefcase me-1 text-info"></i>Completed works: 20 pts</div>
            <div class="col-md-3"><i class="bi bi-chat-dots me-1 text-warning"></i>Responsiveness: 25 pts</div>
        </div>
        <div class="small text-muted mt-1">Future success = current success + growth momentum (demand, responsiveness, and trust).</div>
    </div>
</div>
@endsection