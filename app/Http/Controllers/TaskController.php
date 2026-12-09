<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function create(Project $project)
    {
        $user = auth()->user();
        if ($user->id !== $project->owner_id && !$project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        return view('tasks.create', [
            'project' => $project,
            'statuses' => Task::statuses(),
            'priorities' => ['Very Low', 'Low', 'Medium', 'High', 'Very High'],
        ]);
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $user = auth()->user();
        if ($user->id !== $project->owner_id && !$project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $estimatedMinutes = null;
        if ($request->estimated_hours || $request->estimated_minutes) {
            $estimatedMinutes = ($request->estimated_hours * 60) + ($request->estimated_minutes ?? 0);
        }

        $maxPosition = $project->tasks()
            ->where('status', $request->status)
            ->max('position') ?? 0;

        $task = Task::create([
            'project_id' => $project->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'assigned_to' => $request->assigned_to,
            'estimated_minutes' => $estimatedMinutes,
            'position' => $maxPosition + 1,
        ]);

        return redirect()->route('projects.board', $project)->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $user = auth()->user();
        if ($user->id !== $task->project->owner_id && !$task->project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        return view('tasks.show', [
            'task' => $task,
            'project' => $task->project,
            'statuses' => Task::statuses(),
            'priorities' => ['Very Low', 'Low', 'Medium', 'High', 'Very High'],
            'projectUsers' => $this->getProjectUsers($task->project),
        ]);
    }

    public function edit(Task $task)
    {
        $user = auth()->user();
        if ($user->id !== $task->project->owner_id && !$task->project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $estimatedHours = $task->estimated_minutes ? intdiv($task->estimated_minutes, 60) : 0;
        $estimatedMins = $task->estimated_minutes ? $task->estimated_minutes % 60 : 0;

        return view('tasks.edit', [
            'task' => $task,
            'project' => $task->project,
            'statuses' => Task::statuses(),
            'priorities' => ['Very Low', 'Low', 'Medium', 'High', 'Very High'],
            'estimatedHours' => $estimatedHours,
            'estimatedMinutes' => $estimatedMins,
            'projectUsers' => $this->getProjectUsers($task->project),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $user = auth()->user();
        if ($user->id !== $task->project->owner_id && !$task->project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $estimatedMinutes = null;
        if ($request->estimated_hours || $request->estimated_minutes) {
            $estimatedMinutes = ($request->estimated_hours * 60) + ($request->estimated_minutes ?? 0);
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'assigned_to' => $request->assigned_to,
            'estimated_minutes' => $estimatedMinutes,
        ]);

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function delete(Task $task)
    {
        $user = auth()->user();
        if ($user->id !== $task->project->owner_id && !$task->project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $projectId = $task->project_id;
        $task->delete();

        return redirect()->route('projects.board', $projectId)->with('success', 'Task deleted successfully.');
    }

    public function move(Request $request, Task $task)
    {
        $user = auth()->user();
        if ($user->id !== $task->project->owner_id && !$task->project->members()->where('user_id', $user->id)->exists()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Backlog,To Do,In Progress,On Hold,Done,Cancelled',
            'position' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $task) {
            $oldStatus = $task->status;
            $newStatus = $request->status;
            $newPosition = $request->position;

            if ($oldStatus !== $newStatus) {
                $otherTasks = Task::where('project_id', $task->project_id)
                    ->where('status', $oldStatus)
                    ->where('id', '!=', $task->id)
                    ->where('position', '>', $task->position)
                    ->update(['position' => DB::raw('position - 1')]);

                $insertPosition = $newPosition;
                Task::where('project_id', $task->project_id)
                    ->where('status', $newStatus)
                    ->where('position', '>=', $insertPosition)
                    ->update(['position' => DB::raw('position + 1')]);

                $task->update([
                    'status' => $newStatus,
                    'position' => $insertPosition,
                ]);
            } else {
                if ($newPosition > $task->position) {
                    Task::where('project_id', $task->project_id)
                        ->where('status', $newStatus)
                        ->where('id', '!=', $task->id)
                        ->whereBetween('position', [$task->position + 1, $newPosition])
                        ->update(['position' => DB::raw('position - 1')]);
                } elseif ($newPosition < $task->position) {
                    Task::where('project_id', $task->project_id)
                        ->where('status', $newStatus)
                        ->where('id', '!=', $task->id)
                        ->whereBetween('position', [$newPosition, $task->position - 1])
                        ->update(['position' => DB::raw('position + 1')]);
                }

                $task->update(['position' => $newPosition]);
            }
        });

        return response()->json(['success' => true]);
    }

    public function myTasks()
    {
        $user = auth()->user();
        $filters = [
            'search' => request('search'),
            'project' => request('project'),
            'status' => request('status'),
            'deadline' => request('deadline'),
            'priority' => request('priority'),
            'estimated_time' => request('estimated_time'),
            'include_unassigned' => request('include_unassigned', false),
        ];

        $accessibleProjectIds = Project::where('owner_id', $user->id)
            ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->where('is_archived', false)
            ->pluck('id');

        $query = Task::whereIn('project_id', $accessibleProjectIds);

        if (!$filters['include_unassigned']) {
            $query = $query->where('assigned_to', $user->id);
        } else {
            $query = $query->where(fn($q) => $q->where('assigned_to', $user->id)->orWhereNull('assigned_to'));
        }

        if ($filters['project']) {
            $query = $query->where('project_id', $filters['project']);
        }

        if ($filters['status']) {
            $query = $query->where('status', $filters['status']);
        }

        if ($filters['deadline']) {
            $today = now()->startOfDay();
            $query = match ($filters['deadline']) {
                'overdue' => $query->where('due_date', '<', $today),
                'today' => $query->whereBetween('due_date', [$today, $today->copy()->endOfDay()]),
                'this_week' => $query->whereBetween('due_date', [$today, $today->copy()->addDays(7)]),
                default => $query,
            };
        }

        if ($filters['priority']) {
            $query = $query->where('priority', $filters['priority']);
        }

        if ($filters['estimated_time']) {
            $maxMinutes = match ($filters['estimated_time']) {
                'up_to_15' => 15,
                'up_to_30' => 30,
                'up_to_60' => 60,
                default => null,
            };

            if ($maxMinutes) {
                $query = $query->where('estimated_minutes', '<=', $maxMinutes)
                    ->whereNotNull('estimated_minutes');
            } elseif ($filters['estimated_time'] === 'no_estimate') {
                $query = $query->whereNull('estimated_minutes');
            }
        }

        if ($filters['search']) {
            $query = $query->where('title', 'like', "%{$filters['search']}%");
        }

        $sort = request('sort', 'due_date');
        $direction = request('direction', 'asc');

        $query = $query->orderBy($sort, $direction)
            ->with('project', 'assignee')
            ->paginate(20);

        $allProjects = Project::whereIn('id', $accessibleProjectIds)->orderBy('name')->get();

        return view('tasks.my-tasks', [
            'tasks' => $query,
            'filters' => $filters,
            'allProjects' => $allProjects,
            'statuses' => Task::statuses(),
            'priorities' => ['Very Low', 'Low', 'Medium', 'High', 'Very High'],
        ]);
    }

    private function getProjectUsers(Project $project)
    {
        return $project->memberUsers()
            ->where('users.id', '!=', $project->owner_id)
            ->get()
            ->prepend($project->owner);
    }
}
