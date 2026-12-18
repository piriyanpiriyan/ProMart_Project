@extends('layouts.dashboard')

@section('dashboard-content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4">
            <h4 class="fw-bold mb-1">Create Your Company Profile</h4>
            <p class="text-muted small mb-4">Register your business to start publishing services on ProMart.lk. Your profile will be reviewed by an administrator before being published.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    @foreach ($errors->all() as $error)
                        <div class="small">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('company.profile.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company Name *</label>
                        <input type="text" name="company_name" class="form-control" required value="{{ old('company_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select category</option>
                            @foreach (\App\Models\Category::all() as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Registration Number (optional)</label>
                        <input type="text" name="registration_no" class="form-control" value="{{ old('registration_no') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Website (optional)</label>
                        <input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control" required value="{{ old('city') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address *</label>
                        <input type="text" name="address" class="form-control" required value="{{ old('address') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Company Description *</label>
                        <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Logo (optional)</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-4">Save Company Profile</button>
            </form>
        </div>
    </div>
</div>
@endsection