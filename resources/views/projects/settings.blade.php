@extends('layouts.app')

@section('title', 'Project Settings')
@section('header', $project->name . ' Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Project Appearance -->
    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-8 backdrop-blur-sm">
        <h3 class="text-lg font-semibold text-cyan-400 mb-6">Project Appearance</h3>
        <form action="{{ route('projects.updateAppearance', $project) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Icon Selection -->
            <div>
                <label class="block text-sm font-medium text-slate-200 mb-4">Project Icon</label>
                <div class="grid grid-cols-5 gap-3">
                    @foreach (\App\Models\Project::getIconOptions() as $icon => $name)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="icon" value="{{ $icon }}" {{ $project->icon === $icon ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-full p-4 text-center border-2 border-slate-600/50 rounded-lg bg-slate-700/20 hover:bg-slate-700/40 hover:border-cyan-500/50 peer-checked:border-cyan-500 peer-checked:bg-cyan-500/10 transition">
                                <div class="text-3xl mb-2">{{ $icon }}</div>
                                <div class="text-xs text-slate-400 peer-checked:text-cyan-400">{{ $name }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Color Selection -->
            <div>
                <label class="block text-sm font-medium text-slate-200 mb-4">Project Color</label>
                <div class="grid grid-cols-5 gap-3">
                    @foreach (\App\Models\Project::getColorSchemes() as $scheme => $config)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="color_scheme" value="{{ $scheme }}" {{ $project->color_scheme === $scheme ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-full p-6 border-2 border-slate-600/50 rounded-lg bg-gradient-to-br {{ $config['bg'] }} {{ $config['border'] }} hover:border-cyan-500/50 peer-checked:border-cyan-500 peer-checked:ring-2 peer-checked:ring-cyan-500/50 transition cursor-pointer">
                                <div class="text-xs font-medium text-center text-slate-300 peer-checked:text-cyan-300">{{ $config['name'] }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Save Appearance</button>
        </form>
    </div>

    <!-- Project Details -->
        <h3 class="text-lg font-semibold text-cyan-400 mb-6">Project Details</h3>
        <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-200 mb-2">Project Name</label>
                <input type="text" id="name" name="name" value="{{ $project->name }}" required class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-200 mb-2">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">{{ $project->description }}</textarea>
            </div>

            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Save Changes</button>
        </form>
    </div>

    <!-- Members Management -->
    <div class="bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg p-8 backdrop-blur-sm">
        <h3 class="text-lg font-semibold text-cyan-400 mb-6">Project Members</h3>

        <!-- Current Members -->
        <div class="mb-8">
            <h4 class="font-medium text-slate-200 mb-4">Members</h4>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-4 bg-slate-700/30 border border-slate-600/30 rounded-lg">
                    <div>
                        <p class="font-medium text-slate-100">{{ $owner->name }}</p>
                        <p class="text-sm text-slate-400">{{ $owner->email }}</p>
                    </div>
                    <span class="inline-block text-xs font-semibold text-purple-300 bg-purple-500/30 border border-purple-400/30 px-3 py-1 rounded-full">Owner</span>
                </div>

                @foreach ($members->where('id', '!=', $owner->id) as $member)
                    <div class="flex items-center justify-between p-4 border border-slate-600/50 bg-slate-700/20 rounded-lg hover:bg-slate-700/40 transition">
                        <div>
                            <p class="font-medium text-slate-100">{{ $member->name }}</p>
                            <p class="text-sm text-slate-400">{{ $member->email }}</p>
                        </div>
                        <form action="{{ route('projects.removeMember', [$project, $member]) }}" method="POST" onsubmit="return confirm('Remove this member?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-medium transition">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Add Member -->
        <div class="border-t border-slate-600/50 pt-8">
            <h4 class="font-medium text-slate-200 mb-4">Add Member</h4>
            <form action="{{ route('projects.addMember', $project) }}" method="POST" class="flex gap-4">
                @csrf
                <input type="email" name="email" placeholder="Enter email address" required class="flex-1 px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 transition font-medium">Add</button>
            </form>
            @error('email')
                <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Archive Project -->
    <div class="bg-gradient-to-br from-red-900/20 via-red-800/10 to-slate-900/50 border border-red-700/30 rounded-xl shadow-lg p-8 backdrop-blur-sm">
        <h3 class="text-lg font-semibold text-red-400 mb-6">Danger Zone</h3>
        <div class="mb-6">
            <p class="text-sm text-slate-300 mb-4">Archived projects are hidden from active views but can be restored later.</p>
            <form action="{{ route('projects.archive', $project) }}" method="POST">
                @csrf
                @method('PUT')
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">Archive Project</button>
            </form>
        </div>
    </div>
</div>
@endsection
