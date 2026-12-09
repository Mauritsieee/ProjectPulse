@extends('layouts.app')

@section('title', 'Create Task - ' . $project->name)
@section('header', 'Create Task in ' . $project->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-lg">
        <form action="{{ route('tasks.store', $project) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-slate-200 mb-2">Title <span class="text-red-400">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="input-field @error('title') border-red-500 @enderror" placeholder="Enter task title">
                @error('title')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="input-field @error('description') border-red-500 @enderror" placeholder="Describe your task...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-200 mb-2">Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status" required class="select-field @error('status') border-red-500 @enderror">
                        <option value="">Select status</option>
                        <option value="Backlog" {{ old('status') == 'Backlog' ? 'selected' : '' }}>Backlog</option>
                        <option value="To Do" {{ old('status') == 'To Do' ? 'selected' : '' }}>To Do</option>
                        <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="On Hold" {{ old('status') == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="Done" {{ old('status') == 'Done' ? 'selected' : '' }}>Done</option>
                        <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    @error('status')
                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-200 mb-2">Priority</label>
                    <select id="priority" name="priority" class="select-field @error('priority') border-red-500 @enderror">
                        <option value="">No priority</option>
                        <option value="Very Low" {{ old('priority') == 'Very Low' ? 'selected' : '' }}>Very Low</option>
                        <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Very High" {{ old('priority') == 'Very High' ? 'selected' : '' }}>Very High</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="due_date" class="block text-sm font-medium text-slate-200 mb-2">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="{{ old('due_date') }}" class="input-field">
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-slate-200 mb-2">Assign To</label>
                    <select id="assigned_to" name="assigned_to" class="select-field">
                        <option value="">Unassigned</option>
                        @foreach (\App\Models\User::where('id', auth()->id())->orWhereHas('projectMemberships', fn($q) => $q->where('project_id', $project->id))->get() as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-2">Estimated Time</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <input type="number" name="estimated_hours" min="0" placeholder="Hours" value="{{ old('estimated_hours') }}" class="input-field">
                    </div>
                    <div>
                        <input type="number" name="estimated_minutes" min="0" max="59" placeholder="Minutes" value="{{ old('estimated_minutes') }}" class="input-field">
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
