@extends('layouts.admin')

@section('title', 'Projects')
@section('header', 'Projects Portfolio')

@section('header-actions')
    <a href="{{ route('admin.projects.create') }}"
       class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition">
        + Add Project
    </a>
@endsection

@section('content')
    <form method="GET" class="mb-5 flex flex-wrap gap-3">
        <select name="category" class="px-3 py-2 rounded-lg bg-white shadow-sm border border-slate-200 text-xs text-slate-800">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ ucfirst($cat) }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 rounded-lg bg-white shadow-sm border border-slate-200 text-xs text-slate-800">
            <option value="">All Statuses</option>
            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            <option value="ongoing" @selected(request('status') === 'ongoing')>Ongoing</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs text-slate-700">Filter</button>
    </form>

    <div class="bg-white shadow-sm border border-slate-200 rounded-xl overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Project</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Media</th>
                    <th class="px-4 py-3">Views</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($projects as $project)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($project->cover_url)
                                    <img src="{{ $project->cover_url }}" alt="" class="w-12 h-9 rounded object-cover bg-slate-100">
                                @else
                                    <div class="w-12 h-9 rounded bg-slate-100 flex items-center justify-center text-xs text-slate-500">N/A</div>
                                @endif
                                <div>
                                    <div class="font-medium text-slate-900">
                                        {{ $project->title['en'] ?? $project->slug }}
                                        @if($project->featured)
                                            <span class="ml-1.5 text-[10px] px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-700">Featured</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500">{{ $project->city['en'] ?? '' }} â€¢ {{ $project->year }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ ucfirst($project->category) }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $project->status === 'completed' ? 'bg-emerald-500/15 text-emerald-700' : 'bg-amber-500/15 text-amber-700' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ count($project->gallery ?? []) }} imgs â€¢ {{ count($project->videos ?? []) }} vids
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-700">{{ $project->views_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-xs text-emerald-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.projects.duplicate', $project) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-sky-600 hover:underline">Duplicate</button>
                            </form>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500 text-sm">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $projects->links() }}</div>
@endsection

