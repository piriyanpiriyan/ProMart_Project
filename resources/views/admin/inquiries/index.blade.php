@extends('layouts.dashboard')

@section('dashboard-content')
<div class="mb-4">
    <h4 class="mb-0 fw-bold">All Inquiries</h4>
    <div class="text-muted small">Inquiries sent across all companies on the platform.</div>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Company</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inquiries as $inquiry)
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $inquiry->name }}</div>
                            <div class="text-muted small">{{ $inquiry->email }}</div>
                            @if ($inquiry->phone)
                                <div class="text-muted small"><i class="bi bi-telephone me-1"></i>{{ $inquiry->phone }}</div>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $inquiry->company->company_name ?? '-' }}</td>
                        <td class="text-muted small">{{ $inquiry->subject ?? 'General inquiry' }}</td>
                        <td class="text-muted small">{{ $inquiry->created_at->format('d M Y') }}</td>
                        <td>
                            @include('partials.inquiry-status', ['status' => $inquiry->status])
                        </td>
                        <td class="text-end">
                            @include('partials.inquiry-status-actions')
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection