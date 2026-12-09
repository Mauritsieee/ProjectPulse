@extends('layouts.app')

@section('title', 'My Tasks')
@section('header', 'My Tasks')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-4 backdrop-blur-sm">
        <form method="GET" class="space-y-4">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-48">
                    <input type="text" name="search" placeholder="Search tasks..." value="{{ $filters['search'] }}" class="w-full px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                </div>

                <select name="project" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="">All Projects</option>
                    @foreach ($allProjects as $project)
                        <option value="{{ $project->id }}" {{ (string)$filters['project'] === (string)$project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                    @endforeach
                </select>

                <select name="status" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap gap-4">
                <select name="deadline" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="">All Dates</option>
                    <option value="overdue" {{ $filters['deadline'] === 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="today" {{ $filters['deadline'] === 'today' ? 'selected' : '' }}>Due Today</option>
                    <option value="this_week" {{ $filters['deadline'] === 'this_week' ? 'selected' : '' }}>Due This Week</option>
                </select>

                <select name="priority" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="">All Priorities</option>
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority }}" {{ $filters['priority'] === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                    @endforeach
                </select>

                <select name="estimated_time" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="">All Times</option>
                    <option value="up_to_15" {{ $filters['estimated_time'] === 'up_to_15' ? 'selected' : '' }}>Up to 15 min</option>
                    <option value="up_to_30" {{ $filters['estimated_time'] === 'up_to_30' ? 'selected' : '' }}>Up to 30 min</option>
                    <option value="up_to_60" {{ $filters['estimated_time'] === 'up_to_60' ? 'selected' : '' }}>Up to 1 hour</option>
                    <option value="no_estimate" {{ $filters['estimated_time'] === 'no_estimate' ? 'selected' : '' }}>No estimate</option>
                </select>

                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Filter</button>
            </div>

            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="include_unassigned" value="1" {{ $filters['include_unassigned'] ? 'checked' : '' }} class="rounded bg-slate-700/40 border-slate-600/50">
                    <span class="text-sm text-slate-200">Include unassigned tasks</span>
                </label>

                <select name="sort" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    <option value="due_date">Sort by Due Date</option>
                    <option value="priority">Sort by Priority</option>
                    <option value="estimated_minutes">Sort by Time</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Tasks Table -->
    @if ($tasks->count() > 0)
        <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg overflow-hidden backdrop-blur-sm">
            <table class="w-full">
                <thead class="bg-slate-800/60 border-b border-slate-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Project</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Due</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Priority</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-cyan-400">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @foreach ($tasks as $task)
                        <tr class="hover:bg-slate-700/40 transition">
                            <td class="px-6 py-4">
                                <a href="{{ route('tasks.show', $task) }}" class="font-medium text-cyan-400 hover:text-cyan-300 transition">{{ $task->title }}</a>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                <a href="{{ route('projects.board', $task->project) }}" class="hover:text-cyan-400 transition">{{ $task->project->name }}</a>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ match($task->status) {
                                    'Backlog' => 'bg-slate-700/50 text-slate-300',
                                    'To Do' => 'bg-blue-500/30 text-blue-300 border border-blue-400/30',
                                    'In Progress' => 'bg-purple-500/30 text-purple-300 border border-purple-400/30',
                                    'On Hold' => 'bg-yellow-500/30 text-yellow-300 border border-yellow-400/30',
                                    'Done' => 'bg-green-500/30 text-green-300 border border-green-400/30',
                                    'Cancelled' => 'bg-red-500/30 text-red-300 border border-red-400/30',
                                    default => 'bg-slate-700/50 text-slate-300',
                                } }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm {{ $task->due_date && $task->due_date < now() && in_array($task->status, ['Backlog', 'To Do', 'In Progress', 'On Hold']) ? 'text-red-400 font-semibold' : 'text-slate-300' }}">
                                {{ $task->due_date?->format('M d') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($task->priority)
                                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ match($task->priority) {
                                        'Very Low' => 'bg-slate-700/50 text-slate-300',
                                        'Low' => 'bg-blue-500/30 text-blue-300 border border-blue-400/30',
                                        'Medium' => 'bg-yellow-500/30 text-yellow-300 border border-yellow-400/30',
                                        'High' => 'bg-orange-500/30 text-orange-300 border border-orange-400/30',
                                        'Very High' => 'bg-red-500/30 text-red-300 border border-red-400/30',
                                        default => 'bg-slate-700/50 text-slate-300',
                                    } }}">
                                        {{ $task->priority }}
                                    </span>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-300">
                                {{ $task->getFormattedEstimate() ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $tasks->links() }}
    @else
        <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-12 text-center backdrop-blur-sm">
            <svg class="w-12 h-12 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-slate-300">No tasks found matching your filters.</p>
        </div>
    @endif
</div>
@endsection
