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
        $project->load(['chapters.sections']);
        return Inertia::render('Editor/Index', [
            'project' => $project
        ]);
    }
}
