@extends('layouts.app')

@section('title', 'Create Project')
@section('header', 'Create New Project')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card-lg">
        <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-200 mb-2">Project Name <span class="text-red-400">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="input-field @error('name') border-red-500 @enderror" placeholder="e.g., Website Redesign">
                @error('name')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="input-field @error('description') border-red-500 @enderror" placeholder="Describe your project...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium shadow-lg">
                    Create Project
                </button>
                <a href="{{ route('projects.index') }}" class="flex-1 px-6 py-3 bg-slate-700/40 text-slate-200 border border-slate-600/50 rounded-lg hover:bg-slate-700/60 transition font-medium text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
