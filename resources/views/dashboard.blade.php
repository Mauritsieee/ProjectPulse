@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Welcome Section -->
    <div class="mt-2">
        <div class="text-sm text-slate-400 mb-1">Welcome back</div>
        <h1 class="text-4xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-purple-400 bg-clip-text text-transparent">
            {{ auth()->user()->name }}
        </h1>
        <p class="text-slate-400 text-sm mt-2">Here's what's happening with your projects today</p>
    </div>
    <!-- Needs Attention Section -->
    <div>
        <h3 class="text-lg font-semibold text-slate-100 mb-6 flex items-center">
            <span class="inline-block w-1 h-6 bg-gradient-header mr-3 rounded-full"></span>
            Needs Attention
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('tasks.my-tasks', ['deadline' => 'overdue']) }}" class="group relative overflow-hidden rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-105">
                <!-- Background with gradient -->
                <div class="absolute inset-0 bg-gradient-to-br from-red-500/20 via-red-500/10 to-transparent opacity-100"></div>
                <div class="absolute inset-0 border border-red-500/30 rounded-2xl"></div>
                
                <div class="relative flex items-center justify-between z-10">
                    <div>
                        <p class="text-sm text-red-300 font-medium">Overdue Tasks</p>
                        <p class="text-5xl font-bold text-red-400 mt-2">{{ $overdueTasks }}</p>
                        <p class="text-xs text-red-300 mt-3">Needs immediate attention</p>
                    </div>
                    <div class="text-6xl opacity-20 group-hover:opacity-30 transition">🔴</div>
                </div>
            </a>

            <a href="{{ route('tasks.my-tasks', ['deadline' => 'today']) }}" class="group relative overflow-hidden rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/20 via-yellow-500/10 to-transparent opacity-100"></div>
                <div class="absolute inset-0 border border-yellow-500/30 rounded-2xl"></div>
                
                <div class="relative flex items-center justify-between z-10">
                    <div>
                        <p class="text-sm text-yellow-300 font-medium">Due Today</p>
                        <p class="text-5xl font-bold text-yellow-400 mt-2">{{ $dueTodayTasks }}</p>
                        <p class="text-xs text-yellow-300 mt-3">Complete before EOD</p>
                    </div>
                    <div class="text-6xl opacity-20 group-hover:opacity-30 transition">⏰</div>
                </div>
            </a>

            <a href="{{ route('tasks.my-tasks', ['deadline' => 'this_week']) }}" class="group relative overflow-hidden rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/20 via-cyan-500/10 to-transparent opacity-100"></div>
                <div class="absolute inset-0 border border-cyan-500/30 rounded-2xl"></div>
                
                <div class="relative flex items-center justify-between z-10">
                    <div>
                        <p class="text-sm text-cyan-300 font-medium">This Week</p>
                        <p class="text-5xl font-bold text-cyan-400 mt-2">{{ $dueIn7Days }}</p>
                        <p class="text-xs text-cyan-300 mt-3">Plan ahead</p>
                    </div>
                    <div class="text-6xl opacity-20 group-hover:opacity-30 transition">📅</div>
                </div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Upcoming Tasks - Kanban Style -->
        <div>
            <h3 class="text-lg font-semibold text-slate-100 mb-6 flex items-center">
                <span class="inline-block w-1 h-6 bg-blue-400 mr-3 rounded-full"></span>
                Upcoming Tasks
            </h3>
            @if ($upcomingTasks->count() > 0)
                <div class="space-y-3">
                    @foreach ($upcomingTasks as $task)
                        <a href="{{ route('tasks.show', $task) }}" class="group relative overflow-hidden rounded-xl p-5 bg-gradient-to-br from-blue-500/10 via-blue-500/5 to-transparent border border-blue-500/20 hover:border-blue-500/40 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/10 cursor-pointer block">
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-slate-100 group-hover:text-blue-300 transition flex-1 truncate pr-2">{{ $task->title }}</h4>
                                    <div class="text-xs font-medium px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-300 flex-shrink-0 whitespace-nowrap">
                                        @if ($task->due_date)
                                            {{ $task->due_date->format('M d') }}
                                        @endif
                                    </div>
                                </div>
                                <p class="text-sm text-slate-400 mb-3">{{ $task->project->name }}</p>
                                <div class="flex items-center justify-between">
                                    <div class="text-xs text-slate-500">
                                        @if ($task->estimated_minutes)
                                            <span class="text-blue-400 font-medium">⏱ {{ $task->getFormattedEstimate() }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl p-8 text-center bg-gradient-to-br from-slate-800/50 to-slate-900/50 border border-slate-700/50">
                    <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-slate-400">No upcoming tasks</p>
                </div>
            @endif
        </div>

        <!-- Quick Tasks -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-slate-100 flex items-center">
                    <span class="inline-block w-1 h-6 bg-green-400 mr-3 rounded-full"></span>
                    Quick Tasks (≤30 min)
                </h3>
                @if ($quickTasks->count() > 0)
                    <a href="{{ route('tasks.my-tasks', ['estimated_time' => 'up_to_30']) }}" class="text-sm text-green-400 hover:text-green-300 transition font-medium">View all →</a>
                @endif
            </div>
            @if ($quickTasks->count() > 0)
                <div class="space-y-3">
                    @foreach ($quickTasks as $task)
                        <a href="{{ route('tasks.show', $task) }}" class="group relative overflow-hidden rounded-xl p-5 bg-gradient-to-br from-green-500/10 via-green-500/5 to-transparent border border-green-500/20 hover:border-green-500/40 transition-all duration-300 hover:shadow-lg hover:shadow-green-500/10 cursor-pointer block">
                            <div class="relative z-10">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-slate-100 group-hover:text-green-300 transition flex-1 truncate pr-2">{{ $task->title }}</h4>
                                    @if ($task->estimated_minutes)
                                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-500/30 text-green-300 flex-shrink-0 whitespace-nowrap">{{ $task->getFormattedEstimate() }}</span>
                                    @endif
                                </div>
                                <p class="text-sm text-slate-400">{{ $task->project->name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl p-8 text-center bg-gradient-to-br from-slate-800/50 to-slate-900/50 border border-slate-700/50">
                    <svg class="w-12 h-12 text-slate-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6m-6-6h-6" />
                    </svg>
                    <p class="text-slate-400">No quick tasks available</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Projects - Colorful Grid -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-100 flex items-center">
                <span class="inline-block w-1 h-6 bg-purple-400 mr-3 rounded-full"></span>
                Recent Projects
            </h3>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-lg transition font-medium text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Project
            </a>
        </div>

        @if ($recentProjects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                @foreach ($recentProjects as $index => $item)
                    @php
                        $colors = [
                            ['bg' => 'from-blue-500/20 via-cyan-500/10 to-transparent', 'border' => 'border-blue-500/30', 'icon' => '🎨', 'accent' => 'text-blue-400'],
                            ['bg' => 'from-purple-500/20 via-pink-500/10 to-transparent', 'border' => 'border-purple-500/30', 'icon' => '📱', 'accent' => 'text-purple-400'],
                            ['bg' => 'from-green-500/20 via-emerald-500/10 to-transparent', 'border' => 'border-green-500/30', 'icon' => '🚀', 'accent' => 'text-green-400'],
                            ['bg' => 'from-yellow-500/20 via-orange-500/10 to-transparent', 'border' => 'border-yellow-500/30', 'icon' => '⚡', 'accent' => 'text-yellow-400'],
                            ['bg' => 'from-pink-500/20 via-rose-500/10 to-transparent', 'border' => 'border-pink-500/30', 'icon' => '💎', 'accent' => 'text-pink-400'],
                        ];
                        $color = $colors[$index % count($colors)];
                    @endphp
                    <a href="{{ route('projects.board', $item['project']) }}" class="group relative overflow-hidden rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $color['bg'] }}"></div>
                        <div class="absolute inset-0 {{ $color['border'] }} border rounded-2xl"></div>
                        
                        <div class="relative z-10">
                            <div class="flex items-start justify-between mb-4">
                                <div class="text-3xl opacity-70 group-hover:opacity-100 transition">{{ $color['icon'] }}</div>
                                <span class="text-xs font-bold px-2 py-1 rounded-full bg-white/10 {{ $color['accent'] }} border border-current/20">{{ $item['userRole'] }}</span>
                            </div>
                            <h4 class="font-bold text-slate-100 group-hover:text-white transition line-clamp-2">{{ $item['project']->name }}</h4>
                            
                            <!-- Progress visualization -->
                            <div class="mt-4 pt-4 border-t border-white/10">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-slate-300">Progress</span>
                                    <span class="text-sm font-bold {{ $color['accent'] }}">{{ $item['openTasksCount'] }}</span>
                                </div>
                                <div class="flex gap-1">
                                    @for ($i = 0; $i < 5; $i++)
                                        <div class="flex-1 h-2 rounded-full {{ $i < ceil($item['openTasksCount'] / 2) ? 'bg-current ' . str_replace('text-', 'bg-', $color['accent']) : 'bg-white/10' }} opacity-70"></div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-pink-500/5 to-transparent"></div>
                <div class="absolute inset-0 border border-purple-500/20 rounded-2xl"></div>
                <div class="relative z-10">
                    <div class="inline-block p-4 bg-purple-500/10 rounded-full mb-4">
                        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6m-6-6h-6" />
                        </svg>
                    </div>
                    <p class="text-slate-300 mb-4 text-lg font-semibold">Get started by creating your first project</p>
                    <a href="{{ route('projects.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-lg transition font-medium">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Create Project
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
