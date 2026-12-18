@inject('scoring', 'App\Services\CompanyScoringService')
@php
    $trust = $scoring->trustScore($company);
    $score = $trust['score'];
@endphp

<div class="trust-score" style="min-width: 160px;">
    <div class="d-flex justify-content-between align-items-center small mb-1">
        <span class="fw-bold text-dark"><i class="bi bi-shield-check me-1 {{ $score >= 60 ? 'text-success' : 'text-warning' }}"></i>Trust Score</span>
        <span class="fw-bold {{ $score >= 60 ? 'text-success' : 'text-warning' }}">{{ $score }}/100</span>
    </div>
    <div class="progress" style="height: 8px;">
        <div class="progress-bar {{ $trust['bar_class'] }}" style="width: {{ $score }}%"></div>
    </div>
    <div class="small text-muted mt-1">{{ $trust['label'] }}</div>
</div>
