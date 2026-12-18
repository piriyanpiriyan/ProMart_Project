@extends('layouts.dashboard')

@section('dashboard-content')
<div class="mb-4">
    <h4 class="mb-0 fw-bold">Customer Inquiries</h4>
    <div class="text-muted small">Messages from customers requesting your services.</div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Service</th>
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
                        </td>
                        <td class="text-muted small">{{ $inquiry->subject ?? 'General inquiry' }}</td>
                        <td class="text-muted small">{{ $inquiry->listing->title ?? '-' }}</td>
                        <td class="text-muted small">{{ $inquiry->created_at->format('d M Y') }}</td>
                        <td>
                            @include('partials.inquiry-status', ['status' => $inquiry->status])
                        </td>
                        <td class="text-end">
                            <a href="{{ route('company.inquiries.show', $inquiry) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No inquiries yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection