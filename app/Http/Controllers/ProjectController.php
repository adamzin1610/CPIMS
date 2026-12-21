<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Display projects
    public function index()
    {
        $user = Auth::user();

        if ($user->role?->role_name === 'Administrator') {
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

        $project->load(['manager', 'members.role', 'issues']);

        $canManageMembers = $this->canManageProject($project);

        $availableMembers = collect();

        if ($canManageMembers) {
            $assignedMemberIds = $project->members()
                ->pluck('users.id')
                ->all();

            $availableMembers = User::with('role')
                ->whereHas('role', function ($query) {
                    $query->whereIn('role_name', [
                        'Site Supervisor',
                        'Contractor',
                    ]);
                })
                ->whereNotIn('id', $assignedMemberIds)
                ->orderBy('name')
                ->get();
        }

        return view('projects.show', compact(
            'project',
            'canManageMembers',
            'availableMembers'
        ));
    }

    // Assign a Site Supervisor or Contractor to a project
    public function addMember(Request $request, Project $project)
    {
        $this->checkProjectManagement($project);

        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $member = User::with('role')->findOrFail($validated['user_id']);

        if (!in_array($member->role?->role_name, [
            'Site Supervisor',
            'Contractor',
        ], true)) {
            return back()->withErrors([
                'user_id' => 'Only Site Supervisors and Contractors can be assigned as project members.',
            ])->withInput();
        }

        if ($project->members()->where('users.id', $member->id)->exists()) {
            return back()->withErrors([
                'user_id' => 'This user is already assigned to the project.',
            ])->withInput();
        }

        $project->members()->attach($member->id, [
            'joined_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'project_member_added',
            'entity_type' => 'project',
            'entity_id' => $project->id,
            'description' => Auth::user()->name . ' assigned ' . $member->name
                . ' to project ' . $project->project_name . '.',
            'metadata' => [
                'member_id' => $member->id,
                'member_email' => $member->email,
            ],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $member->name . ' has been assigned to the project.');
    }

    // Remove a member from a project
    public function removeMember(Project $project, User $user)
    {
        $this->checkProjectManagement($project);

        $isMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        abort_unless($isMember, 404, 'This user is not a member of the project.');

        $project->members()->detach($user->id);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'project_member_removed',
            'entity_type' => 'project',
            'entity_id' => $project->id,
            'description' => Auth::user()->name . ' removed ' . $user->name
                . ' from project ' . $project->project_name . '.',
            'metadata' => [
                'member_id' => $user->id,
                'member_email' => $user->email,
            ],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', $user->name . ' has been removed from the project.');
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

        if ($user->role?->role_name === 'Administrator') {
            return;
        }

        $isManager = $project->manager_id === $user->id;

        $isMember = $project->members()
            ->where('users.id', $user->id)
            ->exists();

        abort_unless($isManager || $isMember, 403);
    }

    // Check whether current user can manage project membership
    private function canManageProject(Project $project): bool
    {
        $user = Auth::user();

        return $user->role?->role_name === 'Administrator'
            || (int) $project->manager_id === (int) $user->id;
    }

    // Check whether user can manage a project
    private function checkProjectManagement(Project $project)
    {
        abort_unless($this->canManageProject($project), 403);
    }
}
