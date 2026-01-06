<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'projects' => Project::where('user_id', auth()->id())->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $valid = $request->validate(['title' => 'required|string|max:255']);
        
        $project = Project::create([
            'title' => $valid['title'],
            'user_id' => auth()->id() // might be null if user not logged in? Middleware ensures auth though.
        ]);

        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $standardChapters = [
            'PENDAHULUAN',
            'TINJAUAN PUSTAKA',
            'METODOLOGI PENELITIAN',
            'HASIL DAN PEMBAHASAN',
            'PENUTUP'
        ];

        foreach ($standardChapters as $index => $title) {
            $project->chapters()->firstOrCreate(
                ['order_index' => $index + 1],
                ['title' => $title]
            );
        }

        $project->load(['chapters.sections']);
        return Inertia::render('Editor/Index', [
            'project' => $project
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $valid = $request->validate([
            'title' => 'sometimes|required|string',
            'metadata' => 'nullable|array',
            'signature_file' => 'nullable|image|max:5120' // 5MB max
        ]);

        $metadata = $valid['metadata'] ?? $project->metadata ?? [];

        if ($request->hasFile('signature_file')) {
            // Delete old one if exists
            if (isset($project->metadata['signature_path'])) {
                \Storage::disk('public')->delete($project->metadata['signature_path']);
            }
            $path = $request->file('signature_file')->store('signatures', 'public');
            $metadata['signature_path'] = $path;
        }

        $project->update([
            'title' => $valid['title'] ?? $project->title,
            'metadata' => $metadata
        ]);
        
        return back();
    }

    public function destroy(Project $project)
    {
        // Guard for security
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        // Delete signature if exists
        if (isset($project->metadata['signature_path'])) {
            \Storage::disk('public')->delete($project->metadata['signature_path']);
        }

        $project->delete();

        return back();
    }
}
