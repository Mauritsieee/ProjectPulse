<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $search = request('search');

        $projects = Project::where('owner_id', $user->id)
            ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->where('is_archived', false);

        if ($search) {
            $projects = $projects->where('name', 'like', "%{$search}%");
        }

        $projects = $projects->with(['owner', 'members'])
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('projects.index', [
            'projects' => $projects,
            'search' => $search,
        ]);
    }

    public function archived()
    {
        $user = auth()->user();
        $search = request('search');

        $projects = Project::where('owner_id', $user->id)
            ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->where('is_archived', true);

        if ($search) {
            $projects = $projects->where('name', 'like', "%{$search}%");
        }

        $projects = $projects->with(['owner', 'members'])
            ->orderByDesc('updated_at')
            ->paginate(12);

        return view('projects.archived', [
            'projects' => $projects,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            'owner_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.board', $project)->with('success', 'Project created successfully.');
    }

    public function board(Project $project)
    {
        $user = auth()->user();
        if ($user->id !== $project->owner_id && !$project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $isOwner = $project->owner_id === $user->id;
        $isMember = $project->members()->where('user_id', $user->id)->exists() || $isOwner;

        if (!$isMember) {
            abort(403);
        }

        $statuses = Task::statuses();
        $filters = [
            'priority' => request('priority'),
            'assigned_to' => request('assigned_to'),
            'estimated_time' => request('estimated_time'),
            'search' => request('search'),
        ];

        $tasksQuery = $project->tasks();

        if ($filters['search']) {
            $tasksQuery = $tasksQuery->where('title', 'like', "%{$filters['search']}%");
        }

        if ($filters['priority']) {
            $tasksQuery = $tasksQuery->where('priority', $filters['priority']);
        }

        if ($filters['assigned_to']) {
            $tasksQuery = $tasksQuery->where('assigned_to', $filters['assigned_to']);
        }

        if ($filters['estimated_time']) {
            $maxMinutes = match ($filters['estimated_time']) {
                'up_to_15' => 15,
                'up_to_30' => 30,
                'up_to_60' => 60,
                default => null,
            };

            if ($maxMinutes) {
                $tasksQuery = $tasksQuery->where('estimated_minutes', '<=', $maxMinutes)
                    ->whereNotNull('estimated_minutes');
            } elseif ($filters['estimated_time'] === 'no_estimate') {
                $tasksQuery = $tasksQuery->whereNull('estimated_minutes');
            }
        }

        $tasks = $tasksQuery->get();
        $tasksByStatus = collect();

        foreach ($statuses as $status) {
            $tasksByStatus[$status] = $tasks
                ->where('status', $status)
                ->sortBy('position')
                ->values();
        }

        $projectUsers = $project->memberUsers()
            ->where('users.id', '!=', $project->owner_id)
            ->get()
            ->prepend($project->owner);

        return view('projects.board', [
            'project' => $project,
            'tasksByStatus' => $tasksByStatus,
            'statuses' => $statuses,
            'isOwner' => $isOwner,
            'isMember' => $isMember,
            'filters' => $filters,
            'hasActiveFilters' => collect($filters)->filter(fn($v) => $v)->count() > 0,
            'projectUsers' => $projectUsers,
            'isArchived' => $project->is_archived,
        ]);
    }

    public function settings(Project $project)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        return view('projects.settings', [
            'project' => $project,
            'members' => $project->memberUsers()->get(),
            'owner' => $project->owner,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $project->update($request->validated());

        return back()->with('success', 'Project updated successfully.');
    }

    public function updateAppearance(Request $request, Project $project)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $validIcons = implode(',', array_keys(Project::getIconOptions()));
        $validColorSchemes = implode(',', array_keys(Project::getColorSchemes()));

        $request->validate([
            'icon' => "required|in:{$validIcons}",
            'color_scheme' => "required|in:{$validColorSchemes}",
        ]);

        $project->update([
            'icon' => $request->icon,
            'color_scheme' => $request->color_scheme,
        ]);

        return back()->with('success', 'Project appearance updated successfully.');
    }

    public function archive(Project $project)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $project->update(['is_archived' => true]);

        return redirect()->route('projects.index')->with('success', 'Project archived successfully.');
    }

    public function restore(Project $project)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $project->update(['is_archived' => false]);

        return redirect()->route('projects.index')->with('success', 'Project restored successfully.');
    }

    public function addMember(Project $project, Request $request)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($project->owner_id === $user->id) {
            return back()->withErrors(['email' => 'The owner cannot be added as a member.']);
        }

        if ($project->members()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['email' => 'This user is already a member of this project.']);
        }

        ProjectMember::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Member added successfully.');
    }

    public function removeMember(Project $project, User $member)
    {
        if (auth()->user()->id !== $project->owner_id) {
            abort(403);
        }

        $projectMember = $project->members()
            ->where('user_id', $member->id)
            ->firstOrFail();

        DB::transaction(function () use ($member, $project) {
            ProjectMember::where('project_id', $project->id)
                ->where('user_id', $member->id)
                ->delete();

            Task::where('project_id', $project->id)
                ->where('assigned_to', $member->id)
                ->update(['assigned_to' => null]);
        });

        return back()->with('success', 'Member removed successfully.');
    }
}
