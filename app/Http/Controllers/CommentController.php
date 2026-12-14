<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Issue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    private function canAccessIssue(Issue $issue): bool
    {
        $user = Auth::user();
        $user->loadMissing('role');

        if ($user->role?->role_name === 'Administrator') {
            return true;
        }

        if (
            $issue->project->manager_id === $user->id
            || $issue->reported_by === $user->id
        ) {
            return true;
        }

        if ($issue->project->members()
            ->where('users.id', $user->id)
            ->exists()) {
            return true;
        }

        return $issue->tasks()
            ->where('assigned_to', $user->id)
            ->exists();
    }

    public function store(Request $request, Issue $issue)
    {
        $issue->loadMissing('project');

        abort_unless($this->canAccessIssue($issue), 403);

        $validated = $request->validate([
            'comment_text' => ['required', 'string', 'max:2000'],
        ]);

        $comment = Comment::create([
            'issue_id' => $issue->id,
            'user_id' => Auth::id(),
            'comment_text' => $validated['comment_text'],
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'comment_added',
            'entity_type' => 'Issue',
            'entity_id' => $issue->id,
            'description' => 'Added a comment to issue: ' . $issue->title,
            'metadata' => [
                'comment_id' => $comment->id,
            ],
        ]);

        return redirect()
            ->route('issues.show', $issue)
            ->with('success', 'Comment added successfully.');
    }
}
