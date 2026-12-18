@extends('layouts.dashboard')

@section('dashboard-content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Project Portfolio</h4>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4 mb-4">
    <h6 class="fw-bold mb-3">Add a Project</h6>
    @if ($errors->any())
        <div class="alert alert-danger py-2">
            @foreach ($errors->all() as $error)
                <div class="small">{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('company.projects.store') }}" class="row g-3" enctype="multipart/form-data">
        @csrf
        <div class="col-md-4">
            <input type="text" name="title" class="form-control" placeholder="Project title" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="location" class="form-control" placeholder="Location">
        </div>
        <div class="col-md-2">
            <input type="date" name="completed_at" class="form-control">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Add Project</button>
        </div>
        <div class="col-12">
            <textarea name="description" class="form-control" rows="3" placeholder="Project description (optional)"></textarea>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Project Photos (optional, up to 4MB each)</label>
            <input type="file" name="photos[]" class="form-control" accept="image/*" multiple>
        </div>
    </form>
</div>

<div class="card p-4">
    <h6 class="fw-bold mb-3">Portfolio Projects</h6>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Completed</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td>
                            @if ($project->photos->isNotEmpty())
                                <img src="{{ $project->photos->first()->url }}" class="rounded" style="width:70px;height:48px;object-fit:cover;" alt="">
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $project->title }}</td>
                        <td class="text-muted small">{{ $project->location ?? '-' }}</td>
                        <td class="text-muted small">{{ $project->completed_at ? $project->completed_at->format('M Y') : '-' }}</td>
                        <td class="text-end">
                            <form action="{{ route('company.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No projects added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection