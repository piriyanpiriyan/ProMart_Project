@extends('layouts.dashboard')

@section('dashboard-content')
<div class="mb-4">
    <h4 class="mb-0 fw-bold">Create Service Listing</h4>
    <div class="text-muted small">New listings require admin approval before appearing publicly.</div>
</div>

@if ($errors->any())
    <div class="alert alert-danger py-2">
        @foreach ($errors->all() as $error)
            <div class="small">{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card p-4">
    <form method="POST" action="{{ route('company.listings.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Listing Title *</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}" placeholder="e.g. House Construction Service">
            </div>
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price (Rs.)</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" placeholder="Leave empty if negotiable">
            </div>
            <div class="col-md-4">
                <label class="form-label">Price Type *</label>
                <select name="price_type" class="form-select" required>
                    @foreach (['fixed' => 'Fixed', 'per_hour' => 'Per Hour', 'per_project' => 'Per Project', 'negotiable' => 'Negotiable'] as $value => $label)
                        <option value="{{ $value }}" {{ old('price_type', 'negotiable') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Location *</label>
                <input type="text" name="location" class="form-control" required value="{{ old('location') }}" placeholder="e.g. Colombo">
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary">Submit Listing</button>
            <a href="{{ route('company.listings.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection