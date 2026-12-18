<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()->route('dashboard');
        }

        return view('company.projects.index', [
            'projects' => $company->projects()->with('photos')->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $company = auth()->user()->company;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location' => ['nullable', 'string', 'max:255'],
            'completed_at' => ['nullable', 'date'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $project = $company->projects()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'location' => $data['location'] ?? null,
            'completed_at' => $data['completed_at'] ?? null,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('project-photos/' . $project->id, 'public');
                $project->photos()->create(['path' => $path]);
            }
        }

        return back()->with('success', 'Project added to your portfolio.');
    }

    public function destroy(Project $project)
    {
        $company = auth()->user()->company;

        if (!$company || $project->company_id !== $company->id) {
            abort(403);
        }

        foreach ($project->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $project->delete();

        return back()->with('success', 'Project removed.');
    }
}