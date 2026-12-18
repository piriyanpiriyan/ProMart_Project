@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Company Profile</h4>
    @if (!$company->is_verified)
        <span class="badge bg-warning text-dark">Pending admin verification</span>
    @else
        <span class="badge badge-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
    @endif
</div>

@if ($errors->any())
    <div class="alert alert-danger py-2">
        @foreach ($errors->all() as $error)
            <div class="small">{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card p-4">
    <form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" class="form-control" required value="{{ old('company_name', $company->company_name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $company->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required value="{{ old('phone', $company->phone) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Registration Number</label>
                <input type="text" name="registration_no" class="form-control" value="{{ old('registration_no', $company->registration_no) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Website</label>
                <input type="url" name="website" class="form-control" value="{{ old('website', $company->website) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" required value="{{ old('city', $company->city) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" required value="{{ old('address', $company->address) }}">
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $company->description) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
                @if ($company->logo)
                    <div class="small text-muted mt-1">Current logo: {{ basename($company->logo) }}</div>
                @endif
            </div>
        </div>
        <button class="btn btn-primary mt-4">Update Profile</button>
    </form>
</div>
@endsection