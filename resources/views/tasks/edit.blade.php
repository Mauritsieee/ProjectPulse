@extends('layouts.app')

@section('title', 'Edit - ' . $task->title)
@section('header', 'Edit Task')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-lg">
        <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-200 mb-2">Title <span class="text-red-400">*</span></label>
                <input type="text" id="title" name="title" value="{{ $task->title }}" required class="input-field @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">Description</label>
                <textarea id="description" name="description" rows="8" class="input-field font-mono @error('description') border-red-500 @enderror" data-markdown-editor>{{ $task->description }}</textarea>
                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-200 mb-2">Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status" required class="select-field">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ $task->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-200 mb-2">Priority</label>
                    <select id="priority" name="priority" class="select-field">
                        <option value="">None</option>
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority }}" {{ $task->priority === $priority ? 'selected' : '' }}>{{ $priority }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="due_date" class="block text-sm font-medium text-slate-200 mb-2">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}" class="input-field">
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-slate-200 mb-2">Assign To</label>
                    <select id="assigned_to" name="assigned_to" class="select-field">
                        <option value="">Unassigned</option>
                        @foreach ($projectUsers as $user)
                            <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-200 mb-2">Estimated Time</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <input type="number" name="estimated_hours" min="0" placeholder="Hours" value="{{ $estimatedHours }}" class="input-field">
                    </div>
                    <div>
                        <input type="number" name="estimated_minutes" min="0" max="59" placeholder="Minutes" value="{{ $estimatedMinutes }}" class="input-field">
                    </div>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium shadow-lg">Save Changes</button>
                <a href="{{ route('tasks.show', $task) }}" class="flex-1 px-6 py-3 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition font-medium text-center">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
