@extends('layouts.app')

@section('title', $task->title)
@section('header', $task->title)

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card-lg">
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <a href="{{ route('projects.board', $task->project) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium transition">← Back to Board</a>
                    <span class="text-xs font-semibold text-slate-300 bg-slate-700/50 border border-slate-600/50 px-3 py-1 rounded-full">{{ $task->project->name }}</span>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">{{ $task->title }}</h1>
            </div>

            @if ($task->description)
                <div id="task-description-display" data-task-id="{{ $task->id }}" data-original-markdown="{{ json_encode($task->description) }}" class="prose prose-sm prose-invert max-w-none mb-8 prose-headings:text-cyan-400 prose-headings:font-bold prose-a:text-cyan-400 prose-a:hover:text-cyan-300 prose-a:underline prose-strong:text-slate-100 prose-code:text-orange-300 prose-code:bg-slate-900 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-pre:bg-slate-900 prose-pre:border prose-pre:border-slate-700 prose-blockquote:border-l-cyan-400 prose-blockquote:text-slate-300 cursor-pointer hover:opacity-80 transition">{{ $task->description }}</div>
            @endif
        </div>
    </div>

    <div class="card-md">
        <div class="space-y-6">
            <div>
                <p class="text-sm text-slate-400 font-medium mb-2">Assigned To</p>
                <div class="flex items-center gap-3">
                    @if ($task->assignee)
                        <div class="w-8 h-8 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-sm">{{ strtoupper(substr($task->assignee->name, 0, 1)) }}</span>
                        </div>
                        <span class="text-slate-100 font-medium">{{ $task->assignee->name }}</span>
                    @else
                        <span class="text-slate-400">Unassigned</span>
                    @endif
                </div>
            </div>

            <div class="border-t border-slate-600/50 pt-6">
                <p class="text-sm text-slate-400 font-medium mb-4">Task Details</p>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Status</p>
                        <p class="text-slate-100">{{ $task->status }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Priority</p>
                        @if ($task->priority)
                            <span class="inline-block px-3 py-1 rounded-lg text-sm font-semibold {{ match($task->priority) {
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
                            <span class="text-slate-500">None</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Due Date</p>
                        <p class="text-slate-100">{{ $task->due_date?->format('M d, Y') ?? 'No date' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Estimated Time</p>
                        <p class="text-slate-100">{{ $task->getFormattedEstimate() ?? 'Not estimated' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-semibold">Created</p>
                        <p class="text-slate-100">{{ $task->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-600/50 pt-6">
                <p class="text-sm text-slate-400 font-medium mb-3">Quick Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="block w-full px-4 py-2 text-center bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 rounded-lg hover:bg-cyan-500/30 transition font-medium">Edit Task</a>
                    <form action="{{ route('tasks.delete', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 text-center bg-red-500/20 text-red-300 border border-red-500/40 rounded-lg hover:bg-red-500/30 transition font-medium">Delete Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
