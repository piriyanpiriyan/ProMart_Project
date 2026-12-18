@php
    $styles = [
        'new' => 'bg-warning text-dark',
        'contacted' => 'bg-info',
        'replied' => 'bg-primary',
        'solved' => 'bg-success',
        'closed' => 'bg-secondary',
    ];
    $class = $styles[$status ?? 'new'] ?? 'bg-secondary';
    $label = ucfirst(str_replace('_', ' ', $status ?? 'new'));
@endphp

<span class="badge {{ $class }}">{{ $label }}</span>