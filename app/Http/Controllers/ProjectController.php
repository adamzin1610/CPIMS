<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Display projects
    public function index()
    {
        $user = Auth::user();

        if ($user->role->role_name === 'Administrator') {
            $projects = Project::with('manager')
                ->latest()
                ->paginate(10);
        } else {
            $projects = Project::where(function ($query) use ($user) {
                $query->where('manager_id', $user->id)
                    ->orWhereHas('members', function ($memberQuery) use ($user) {
                        $memberQuery->where('users.id', $user->id);
                    });
            })
            ->with('manager')
            ->latest()
            ->paginate(10);
        }

        return view('projects.index', compact('projects'));
    }

    // Display project creation form
    public function create()
    {
        return view('projects.create');
    }

    // Save a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planning,in_progress,completed,on_hold',
        ]);

        $validated['manager_id'] = Auth::id();

        Project::create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    // Display project details
    public function show(Project $project)
    {
        $this->checkProjectAccess($project);

        $project->load(['manager', 'members', 'issues']);

        return view('projects.show', compact('project'));
    }

    // Display project editing form
    public function edit(Project $project)
    {
        $this->checkProjectManagement($project);

        return view('projects.edit', compact('project'));
    }

    // Update project information
    public function update(Request $request, Project $project)
    {
        $this->checkProjectManagement($project);

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:planning,in_progress,completed,on_hold',
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    // Delete a project
    public function destroy(Project $project)
    {
        $this->checkProjectManagement($project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    // Check whether user can view a project
    private function checkProjectAccess(Project $project)
    {
        $user = Auth::user();

        if ($user->role->role_name === 'Administrator') {
            return;
        }

        $isManager = $project->manager_id === $user->id;

        $isMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        abort_unless($isManager || $isMember, 403);
    }

    // Check whether user can manage a project
    private function checkProjectManagement(Project $project)
    {
        $user = Auth::user();

        $isAdmin = $user->role->role_name === 'Administrator';
        $isManager = $project->manager_id === $user->id;

        abort_unless($isAdmin || $isManager, 403);
    }
}
