@extends('layouts.app')

@section('title', $company->company_name . ' — Success Analysis')

@section('content')
<div class="page-header py-4 bg-white">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $company->logo_url }}" class="company-logo-lg" alt="">
                <div>
                    <h4 class="mb-1 fw-bold">{{ $company->company_name }}</h4>
                    <div class="text-muted small">
                        Success analysis ·
                        <a href="{{ route('marketplace.company', $company->slug) }}" class="text-decoration-none">View public profile</a>
                    </div>
                </div>
            </div>
            <a href="{{ route('companies.success') }}" class="btn btn-outline-secondary btn-sm">Back to overview</a>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-success text-center">
                <div class="text-muted small">Current Success Rate</div>
                <div class="display-5 fw-bold text-success">{{ $currentScore }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-primary text-center">
                <div class="text-muted small">Predicted Future Success</div>
                <div class="display-5 fw-bold text-primary">{{ $futureScore }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-4 border-warning text-center">
                <div class="text-muted small">Market Position</div>
                <div class="display-5 fw-bold text-warning">#{{ $marketPosition['rank'] }}</div>
                <div class="small text-muted">{{ $marketPosition['tier'] }} of {{ $marketPosition['total'] }} companies</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up me-2"></i>Current vs Future Success</h6>

                @php
                    $labels = array_keys($factors);
                    $values = array_values($factors);
                    $n = count($values);
                    $side = 420; $cx = 210; $cy = 220; $rMax = 160;
                    $colors = ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#0dcaf0'];
                    $points = [];
                    foreach ($values as $i => $v) {
                        $angle = -90 + ($i * 360 / $n);
                        $rad = deg2rad($angle);
                        $r = ($v / 25) * $rMax;
                        $points[] = [round($cx + $r * cos($rad), 1), round($cy + $r * sin($rad), 1)];
                    }
                    $poly = implode(' ', array_map(fn($p) => $p[0] . ',' . $p[1], $points));
                    $grid = '';
                    for ($g = 1; $g <= 4; $g++) {
                        $gp = [];
                        $rr = $rMax * $g / 4;
                        foreach ($values as $i => $v) {
                            $angle = -90 + ($i * 360 / $n);
                            $rad = deg2rad($angle);
                            $gp[] = round($cx + $rr * cos($rad), 1) . ',' . round($cy + $rr * sin($rad), 1);
                        }
                        $grid .= '<polygon points="' . implode(' ', $gp) . '" fill="none" stroke="#e2e8f0" stroke-width="1"/>';
                    }
                    $axes = '';
                    foreach ($values as $i => $v) {
                        $angle = -90 + ($i * 360 / $n);
                        $rad = deg2rad($angle);
                        $axes .= '<line x1="' . $cx . '" y1="' . $cy . '" x2="' . round($cx + $rMax * cos($rad),1) . '" y2="' . round($cy + $rMax * sin($rad),1) . '" stroke="#e2e8f0" stroke-width="1"/>';
                    }
                    $labelPos = [];
                    foreach ($values as $i => $v) {
                        $angle = -90 + ($i * 360 / $n);
                        $rad = deg2rad($angle);
                        $labelPos[] = [round($cx + ($rMax + 24) * cos($rad),1), round($cy + ($rMax + 24) * sin($rad),1), $labels[$i]];
                    }
                @endphp

                <div class="d-flex justify-content-center">
                    <svg width="{{ $side }}" height="{{ $side + 10 }}" viewBox="0 0 {{ $side }} {{ $side + 10 }}">
                        <polygon points="{{ $poly }}" fill="#0d6efd" fill-opacity="0.25" stroke="#0d6efd" stroke-width="2"/>
                        {!! $grid !!}
                        {!! $axes !!}
                        @foreach ($points as $p)
                            <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4" fill="#0d6efd"/>
                        @endforeach
                        @foreach ($labelPos as $lp)
                            <text x="{{ $lp[0] }}" y="{{ $lp[1] }}" font-family="Segoe UI, Arial, sans-serif" font-size="11" fill="#334155" text-anchor="middle" font-weight="600">{{ $lp[2] }}</text>
                        @endforeach
                    </svg>
                </div>

                <h6 class="fw-bold mb-2 mt-3">Factor Breakdown</h6>
                @foreach ($factors as $label => $val)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>{{ $label }}</span>
                            <span class="fw-bold">{{ $val }}/25</span>
                        </div>
                        <div class="progress" style="height:6px;">
                            <div class="progress-bar" style="width:{{ ($val / 25) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">Success Summary</h6>
                <p class="text-muted">{{ $summary }}</p>
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="border rounded-3 p-2">
                            <div class="display-6 fw-bold text-primary">{{ $company->total_listings }}</div>
                            <div class="small text-muted">Service Listings</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-3 p-2">
                            <div class="display-6 fw-bold text-success">{{ $company->projects_count }}</div>
                            <div class="small text-muted">Completed Projects</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-3 p-2">
                            <div class="display-6 fw-bold text-warning">{{ $company->inquiries }}</div>
                            <div class="small text-muted">Inquiries</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded-3 p-2">
                            <div class="display-6 fw-bold text-danger">{{ $company->pending_inquiries }}</div>
                            <div class="small text-muted">Pending / New</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Fastest-Growing Performance</h6>
                @if ($company->projects->isNotEmpty())
                    <div class="list-group list-group-flush">
                        @foreach ($company->projects as $project)
                            <div class="list-group-item px-0 d-flex align-items-center">
                                @if ($project->photos->isNotEmpty())
                                    <img src="{{ $project->photos->first()->url }}" class="rounded me-2" style="width:50px;height:40px;object-fit:cover;" alt="">
                                @endif
                                <div>
                                    <div class="fw-semibold small">{{ $project->title }}</div>
                                    <div class="small text-muted">{{ $project->location ?? '—' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-muted small">No completed projects uploaded yet.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection