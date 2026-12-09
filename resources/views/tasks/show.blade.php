@extends('layouts.app')

@section('title', $task->title)
@section('header', $task->title)

@section('content')
<div class="max-w-4xl mx-auto grid grid-cols-3 gap-6">
    <div class="col-span-2">
        <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-8 backdrop-blur-sm">
            <div class="mb-6">
                <div class="flex items-center justify-between mb-4">
                    <a href="{{ route('projects.board', $task->project) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium transition">← Back to Board</a>
                    <span class="text-xs font-semibold text-slate-300 bg-slate-700/50 border border-slate-600/50 px-3 py-1 rounded-full">{{ $task->project->name }}</span>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">{{ $task->title }}</h1>
            </div>

            @if ($task->description)
                <div class="prose prose-sm max-w-none mb-8">
                    <div class="text-slate-300 whitespace-pre-wrap">{{ $task->description }}</div>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Status</p>
                    <p class="text-lg text-slate-100">{{ $task->status }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Priority</p>
                    <p class="text-lg text-slate-100">{{ $task->priority ?? 'None' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Due Date</p>
                    <p class="text-lg text-slate-100">{{ $task->due_date?->format('M d, Y') ?? 'No date' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400 font-medium mb-1">Estimated Time</p>
                    <p class="text-lg text-slate-100">{{ $task->getFormattedEstimate() ?? 'Not estimated' }}</p>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-600/50">
                <div class="flex gap-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Edit</a>
                    <form action="{{ route('tasks.delete', $task) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-6 backdrop-blur-sm">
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
                <p class="text-sm text-slate-400 font-medium mb-3">Quick Actions</p>
                <div class="space-y-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="block w-full px-4 py-2 text-center bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 rounded-lg hover:bg-cyan-500/30 transition font-medium">Edit Task</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
