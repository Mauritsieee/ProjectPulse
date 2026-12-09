@extends('layouts.app')

@section('title', $project->name)
@section('header', $project->name)

@section('content')
<div class="space-y-6">
    <!-- Project Header -->
    <div class="flex items-center justify-between">
        <div class="flex-1">
            @if ($project->description)
                <p class="text-slate-300 mb-2">{{ $project->description }}</p>
            @endif
            <div class="flex items-center gap-4 text-sm text-slate-400">
                <span>{{ $project->members()->count() + 1 }} members</span>
                <span>{{ $project->tasks()->whereIn('status', ['Backlog', 'To Do', 'In Progress', 'On Hold'])->count() }} open tasks</span>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('tasks.create', $project) }}" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition" @if ($isArchived) style="pointer-events: none; opacity: 0.5;" @endif>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Task
            </a>
            @if ($isOwner)
                <a href="{{ route('projects.settings', $project) }}" class="px-4 py-2 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition">
                    Settings
                </a>
            @endif
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-4 backdrop-blur-sm">
        <form method="GET" class="flex flex-wrap gap-4 items-end" id="filterForm">
            <div class="flex-1 min-w-48">
                <input type="text" name="search" placeholder="Search tasks..." value="{{ $filters['search'] }}" class="w-full px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
            </div>

            <select name="priority" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                <option value="">All Priorities</option>
                <option value="Very Low" {{ $filters['priority'] === 'Very Low' ? 'selected' : '' }}>Very Low</option>
                <option value="Low" {{ $filters['priority'] === 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ $filters['priority'] === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ $filters['priority'] === 'High' ? 'selected' : '' }}>High</option>
                <option value="Very High" {{ $filters['priority'] === 'Very High' ? 'selected' : '' }}>Very High</option>
            </select>

            <select name="assigned_to" class="px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                <option value="">All Assignees</option>
                @foreach ($projectUsers as $user)
                    <option value="{{ $user->id }}" {{ (string)$filters['assigned_to'] === (string)$user->id ? 'selected' : '' }}>{{ $user->name }}</option>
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

            @if ($hasActiveFilters)
                <a href="{{ route('projects.board', $project) }}" class="px-6 py-2 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition">Clear</a>
            @endif
        </form>
    </div>

    <!-- Kanban Board -->
    <div class="flex gap-6 overflow-x-auto pb-6">
        @foreach ($statuses as $status)
            <div class="bg-gradient-to-b from-slate-800/40 via-slate-800/30 to-slate-900/40 border border-slate-700/50 rounded-lg p-4 w-80 max-h-[calc(100vh-300px)] flex flex-col flex-shrink-0 backdrop-blur-sm" data-status="{{ $status }}">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-cyan-300">
                        {{ $status }}
                        <span class="text-sm text-slate-400 font-normal task-count">({{ $tasksByStatus[$status]->count() }})</span>
                    </h3>
                    @if (!$isArchived && in_array($status, ['Backlog', 'To Do']))
                        <button class="p-1 text-slate-400 hover:bg-slate-700/40 hover:text-cyan-400 rounded transition" onclick="document.location.href='{{ route('tasks.create', ['project' => $project, 'status' => $status]) }}'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    @endif
                </div>

                <div class="flex-1 space-y-3 overflow-y-auto">
                    @foreach ($tasksByStatus[$status] as $task)
                        <div draggable="true" class="block bg-gradient-to-br from-slate-700/40 via-slate-700/30 to-slate-800/40 border border-slate-600/50 rounded-lg p-4 shadow-sm hover:shadow-lg hover:from-slate-700/60 hover:via-slate-700/50 transition cursor-grab {{ $task->due_date && $task->due_date < now() && in_array($task->status, ['Backlog', 'To Do', 'In Progress', 'On Hold']) ? 'border-l-4 border-l-red-500' : '' }}" data-task-id="{{ $task->id }}" onclick="window.location.href='{{ route('tasks.show', $task) }}'">
                            <h4 class="font-medium text-slate-100 mb-2">{{ $task->title }}</h4>

                            @if ($task->priority)
                                <span class="inline-block text-xs font-semibold px-2 py-1 rounded mb-2 {{ match($task->priority) {
                                    'Very Low' => 'bg-slate-700/50 text-slate-300',
                                    'Low' => 'bg-blue-500/30 text-blue-300 border border-blue-400/30',
                                    'Medium' => 'bg-yellow-500/30 text-yellow-300 border border-yellow-400/30',
                                    'High' => 'bg-orange-500/30 text-orange-300 border border-orange-400/30',
                                    'Very High' => 'bg-red-500/30 text-red-300 border border-red-400/30',
                                    default => 'bg-slate-700/50 text-slate-300',
                                } }}">
                                    {{ $task->priority }}
                                </span>
                            @endif

                            <div class="text-xs text-slate-400 space-y-1">
                                @if ($task->due_date)
                                    <div class="flex items-center {{ $task->due_date < now() && in_array($task->status, ['Backlog', 'To Do', 'In Progress', 'On Hold']) ? 'text-red-400 font-semibold' : '' }}">
                                        📅 {{ $task->due_date->format('M d') }}
                                    </div>
                                @endif

                                @if ($task->estimated_minutes)
                                    <div class="flex items-center">
                                        ⏱ {{ $task->getFormattedEstimate() }}
                                    </div>
                                @endif

                                @if ($task->assignee)
                                    <div class="flex items-center">
                                        👤 {{ $task->assignee->name }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    @if ($isArchived)
        <div class="bg-yellow-500/20 border border-yellow-500/40 text-yellow-300 rounded-lg p-4 backdrop-blur-sm">
            <p class="text-sm">This project is archived. It is in read-only mode.</p>
        </div>
    @endif
</div>

@if (!$hasActiveFilters && !$isArchived)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tasks = document.querySelectorAll('[data-task-id]');
        const statusColumns = document.querySelectorAll('[data-status]');
        
        tasks.forEach(task => {
            task.addEventListener('dragstart', function(e) {
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('taskId', this.dataset.taskId);
                
                // Create custom drag image
                const dragImage = this.cloneNode(true);
                dragImage.style.opacity = '0.7';
                dragImage.style.transform = 'scale(0.95)';
                document.body.appendChild(dragImage);
                e.dataTransfer.setDragImage(dragImage, 0, 0);
                setTimeout(() => dragImage.remove(), 0);
            });
            
            task.addEventListener('dragend', function(e) {
                this.classList.remove('dragging');
                statusColumns.forEach(col => col.classList.remove('drop-active'));
            });
        });
        
        statusColumns.forEach(column => {
            column.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                this.classList.add('drop-active');
            });
            
            column.addEventListener('dragleave', function(e) {
                if (e.target === this) {
                    this.classList.remove('drop-active');
                }
            });
            
            column.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('drop-active');
                const taskId = e.dataTransfer.getData('taskId');
                const status = this.dataset.status;
                moveTask(taskId, status);
            });
        });
    });

    function moveTask(taskId, newStatus) {
        const taskCard = document.querySelector(`[data-task-id="${taskId}"]`);
        const targetColumn = document.querySelector(`[data-status="${newStatus}"]`);
        
        if (!taskCard || !targetColumn) {
            console.error('Task card:', taskCard, 'Target column:', targetColumn);
            alert('Error: Could not find task or target column');
            return;
        }
        
        // Find the tasks container in the target column (the .space-y-3 div)
        const tasksContainer = targetColumn.querySelector('.space-y-3');
        
        if (!tasksContainer) {
            console.error('Tasks container not found');
            alert('Error: Could not find tasks container');
            return;
        }
        
        fetch(`/tasks/${taskId}/move`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                status: newStatus,
                position: 0,
            }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Move the card in the DOM without reloading
                taskCard.style.transition = 'all 0.2s ease-out';
                taskCard.style.opacity = '0';
                taskCard.style.transform = 'scale(0.95)';
                
                setTimeout(() => {
                    // Append to the tasks container
                    tasksContainer.appendChild(taskCard);
                    
                    // Trigger reflow to ensure the DOM update happens
                    void taskCard.offsetHeight;
                    
                    // Animate back in
                    taskCard.style.opacity = '1';
                    taskCard.style.transform = 'scale(1)';
                }, 200);
            } else {
                console.error('Error moving task:', data.message);
                alert('Error moving task: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Error moving task. Please try again.');
        });
    }

</script>
@endif
@endsection
