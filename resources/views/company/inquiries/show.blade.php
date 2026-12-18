@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Inquiry Details</h4>
    <a href="{{ route('company.inquiries.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Message</h6>
                <div class="d-flex align-items-center gap-2">
                    @include('partials.inquiry-status-actions')
                    @include('partials.inquiry-status', ['status' => $inquiry->status])
                </div>
            </div>
            <div class="mb-3">
                <div class="fw-semibold">{{ $inquiry->name }}</div>
                <div class="small text-muted">{{ $inquiry->email }}</div>
                @if ($inquiry->phone)
                    <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $inquiry->phone }}</div>
                @endif
                @if ($inquiry->listing)
                    <div class="small mt-1"><i class="bi bi-wrench-adjustable me-1"></i>Regarding: {{ $inquiry->listing->title }}</div>
                @endif
                <div class="small text-muted">{{ $inquiry->created_at->diffForHumans() }}</div>
            </div>
            <div class="border rounded-3 p-3 bg-light">
                <div class="fw-semibold small mb-1">{{ $inquiry->subject ?? 'General inquiry' }}</div>
                <p class="text-muted mb-0">{{ $inquiry->message }}</p>
            </div>

            @if ($inquiry->reply)
                <div class="mt-3">
                    <div class="small fw-bold text-success mb-1"><i class="bi bi-reply me-1"></i>Your Reply</div>
                    <div class="border rounded-3 p-3 bg-success bg-opacity-10 text-muted">{{ $inquiry->reply }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Respond to Inquiry</h6>
            @if (session('success'))
                <div class="alert alert-success py-2">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div class="small">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (in_array($inquiry->status, ['new', 'contacted', 'replied'], true))
                <form method="POST" action="{{ route('inquiries.reply', $inquiry) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Reply</label>
                        <textarea name="reply" class="form-control" rows="4" required placeholder="Type your reply to the customer...">{{ old('reply', $inquiry->reply) }}</textarea>
                    </div>
                    <button class="btn btn-primary w-100 btn-sm">Send Reply</button>
                </form>

                <form method="POST" action="{{ route('inquiries.close', $inquiry) }}" class="mt-2">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-outline-secondary w-100 btn-sm">Mark as Closed</button>
                </form>
            @else
                <div class="text-muted small">This inquiry is marked as <strong>{{ $inquiry->status }}</strong> and can no longer be modified.</div>
            @endif
        </div>
    </div>
</div>
@endsection