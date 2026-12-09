@extends('layouts.app')

@section('title', 'Create Task - ' . $project->name)
@section('header', 'Create Task in ' . $project->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-8 backdrop-blur-sm">
        <form action="{{ route('tasks.store', $project) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-200 mb-2">Title <span class="text-red-400">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition @error('title') border-red-500 @enderror" placeholder="Enter task title">
                @error('title')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition @error('description') border-red-500 @enderror" placeholder="Describe your task...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-200 mb-2">Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status" required class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ old('status', 'Backlog') === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-200 mb-2">Priority</label>
                    <select id="priority" name="priority" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                        <option value="">None</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}" {{ old('priority') === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="due_date" class="block text-sm font-medium text-slate-200 mb-2">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-slate-200 mb-2">Assign To</label>
                    <select id="assigned_to" name="assigned_to" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                        <option value="">Unassigned</option>
                        @foreach (\App\Models\User::where('id', auth()->id())->orWhereHas('projectMemberships', fn($q) => $q->where('project_id', $project->id))->get() as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-2">Estimated Time</label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <input type="number" name="estimated_hours" min="0" placeholder="Hours" value="{{ old('estimated_hours') }}" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    </div>
                    <div>
                        <input type="number" name="estimated_minutes" min="0" max="59" placeholder="Minutes" value="{{ old('estimated_minutes') }}" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                    </div>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium shadow-lg">Create Task</button>
                <a href="{{ route('projects.board', $project) }}" class="flex-1 px-6 py-3 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition font-medium text-center">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
