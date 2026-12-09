@extends('layouts.app')

@section('title', 'Projects')
@section('header', 'Projects')

@section('content')
<div class="space-y-6">
    <!-- Search and Create -->
    <div class="flex items-center justify-between gap-4">
        <form method="GET" class="flex gap-3 flex-1">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="search" placeholder="Search projects..." value="{{ $search }}" class="w-full pl-10 pr-4 py-2.5 border border-slate-700/50 rounded-lg bg-slate-800/50 text-slate-100 placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition">
            </div>
            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 text-white rounded-lg transition font-medium">Search</button>
        </form>
        <a href="{{ route('projects.create') }}" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-lg transition font-medium whitespace-nowrap">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New Project
        </a>
    </div>

    <!-- Tabs -->
    <div class="flex gap-2 border-b border-slate-700/50">
        <a href="{{ route('projects.index') }}" class="px-4 py-3 font-medium transition-colors {{ !request()->routeIs('projects.archived') ? 'text-cyan-400 border-b-2 border-cyan-400' : 'text-slate-400 hover:text-slate-300' }}">
            Active Projects
        </a>
        <a href="{{ route('projects.archived') }}" class="px-4 py-3 font-medium transition-colors {{ request()->routeIs('projects.archived') ? 'text-cyan-400 border-b-2 border-cyan-400' : 'text-slate-400 hover:text-slate-300' }}">
            Archived
        </a>
    </div>

    @if ($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $project)
                @php
                    $color = $project->getColorConfig();
                @endphp
                <a href="{{ route('projects.board', $project) }}" class="group relative overflow-hidden rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-br {{ $color['bg'] }}"></div>
                    <div class="absolute inset-0 {{ $color['border'] }} border rounded-2xl"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-4">
                            <div class="text-3xl opacity-70 group-hover:opacity-100 transition">{{ $project->icon }}</div>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ auth()->user()->id === $project->owner_id ? 'bg-purple-500/30 text-purple-300' : 'bg-blue-500/30 text-blue-300' }} border border-current/30">
                                {{ auth()->user()->id === $project->owner_id ? 'Owner' : 'Member' }}
                            </span>
                        </div>
                        
                        <h3 class="text-lg font-bold text-slate-100 group-hover:text-white transition line-clamp-2 mb-2">{{ $project->name }}</h3>
                        
                        @if ($project->description)
                            <p class="text-sm text-slate-400 mb-4 line-clamp-2 group-hover:text-slate-300 transition">{{ $project->description }}</p>
                        @endif
                        
                        <!-- Stats -->
                        <div class="pt-4 border-t border-white/10">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs text-slate-400">Open tasks</span>
                                    <p class="text-sm font-bold {{ $color['accent'] }}">{{ $project->tasks()->whereIn('status', ['Backlog', 'To Do', 'In Progress', 'On Hold'])->count() }}</p>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400">Completed</span>
                                    <p class="text-sm font-bold text-green-400">{{ $project->tasks()->where('status', 'Done')->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @else
        <div class="rounded-2xl p-12 text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-pink-500/5 to-transparent"></div>
            <div class="absolute inset-0 border border-purple-500/20 rounded-2xl"></div>
            <div class="relative z-10">
                <svg class="w-12 h-12 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-slate-300 mb-4 text-lg">{{ $search ? 'No projects found matching your search.' : 'No projects yet. Create one to get started.' }}</p>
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
@endsection
