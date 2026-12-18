@php
    $currentStatus = $status ?? $inquiry->status ?? 'new';
    $transitions = \App\Models\Inquiry::TRANSITIONS[$currentStatus] ?? [];
    $icons = [
        'contacted' => 'telephone',
        'replied' => 'reply',
        'solved' => 'check2-circle',
        'closed' => 'x-circle',
    ];
@endphp

@if (!empty($transitions))
    <div class="dropdown d-inline-block">
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Update Status</button>
        <ul class="dropdown-menu dropdown-menu-end">
            @foreach ($transitions as $transition)
                <li>
                    <form method="POST" action="{{ route('inquiries.status', $inquiry) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $transition }}">
                        <button class="dropdown-item" type="submit">
                            <i class="bi bi-{{ $icons[$transition] ?? 'arrow-right-circle' }} me-2"></i>
                            Mark as {{ ucfirst(str_replace('_', ' ', $transition)) }}
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
@endif
