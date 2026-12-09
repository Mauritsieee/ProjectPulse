<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $accessibleProjectIds = Project::where('owner_id', $user->id)
            ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->where('is_archived', false)
            ->pluck('id');

        $overdueTasks = Task::whereIn('project_id', $accessibleProjectIds)
            ->where('assigned_to', $user->id)
            ->whereIn('status', Task::openStatuses())
            ->where('due_date', '<', Carbon::now()->startOfDay())
            ->count();

        $dueTodayTasks = Task::whereIn('project_id', $accessibleProjectIds)
            ->where('assigned_to', $user->id)
            ->whereIn('status', Task::openStatuses())
            ->whereBetween('due_date', [
                Carbon::now()->startOfDay(),
                Carbon::now()->endOfDay()
            ])
            ->count();

        $dueIn7Days = Task::whereIn('project_id', $accessibleProjectIds)
            ->where('assigned_to', $user->id)
            ->whereIn('status', Task::openStatuses())
            ->whereBetween('due_date', [
                Carbon::now()->addDay()->startOfDay(),
                Carbon::now()->addDays(7)->endOfDay()
            ])
            ->count();

        $upcomingTasks = Task::whereIn('project_id', $accessibleProjectIds)
            ->where('assigned_to', $user->id)
            ->whereIn('status', Task::openStatuses())
            ->where('due_date', '>=', Carbon::now()->startOfDay())
            ->orderBy('due_date')
            ->orderBy('priority')
            ->take(5)
            ->get();

        $quickTasks = Task::whereIn('project_id', $accessibleProjectIds)
            ->where(fn($q) => $q->where('assigned_to', $user->id)->orWhereNull('assigned_to'))
            ->whereIn('status', Task::openStatuses())
            ->where('estimated_minutes', '<=', 30)
            ->whereNotNull('estimated_minutes')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        $recentProjects = Project::where('owner_id', $user->id)
            ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
            ->where('is_archived', false)
            ->with(['owner', 'members'])
            ->orderByDesc('updated_at')
            ->take(5)
            ->get()
            ->map(fn($project) => [
                'project' => $project,
                'openTasksCount' => $project->tasks()
                    ->whereIn('status', Task::openStatuses())
                    ->count(),
                'userRole' => $project->owner_id === $user->id ? 'Owner' : 'Member',
            ]);

        return view('dashboard', [
            'overdueTasks' => $overdueTasks,
            'dueTodayTasks' => $dueTodayTasks,
            'dueIn7Days' => $dueIn7Days,
            'upcomingTasks' => $upcomingTasks,
            'quickTasks' => $quickTasks,
            'recentProjects' => $recentProjects,
            'hasProjects' => Project::where('owner_id', $user->id)
                ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id))
                ->exists(),
        ]);
    }
}
