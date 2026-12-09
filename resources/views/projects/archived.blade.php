@extends('layouts.app')

@section('title', 'Archived Projects')
@section('header', 'Archived Projects')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <form method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="Search archived projects..." value="{{ $search }}" class="flex-1 px-4 py-2 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Search</button>
            </form>
        </div>
        <a href="{{ route('projects.index') }}" class="ml-4 px-6 py-2 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition">
            Back to Active
        </a>
    </div>

    @if ($projects->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($projects as $project)
                <a href="{{ route('projects.board', $project) }}" class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-lg shadow-lg p-6 hover:shadow-xl hover:from-slate-800/70 hover:via-slate-800/60 transition opacity-75 backdrop-blur-sm">
                    <h3 class="text-lg font-semibold text-slate-100 mb-2">{{ $project->name }}</h3>
                    @if ($project->description)
                        <p class="text-sm text-slate-400 mb-4 line-clamp-2">{{ $project->description }}</p>
                    @endif
                    <div class="flex items-center justify-between pt-4 border-t border-slate-700/50">
                        <span class="text-xs font-medium text-slate-300 bg-slate-700/50 border border-slate-600/50 px-3 py-1 rounded-full">
                            Archived
                        </span>
                        <span class="text-sm text-slate-400">
                            {{ $project->tasks()->count() }} tasks
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        {{ $projects->links() }}
    @else
        <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-lg shadow-lg p-12 text-center backdrop-blur-sm">
            <svg class="w-12 h-12 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-slate-300">No archived projects.</p>
        </div>
    @endif
</div>
@endsection
