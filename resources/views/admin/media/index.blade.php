@extends('layouts.admin')

@section('title', 'Media & Videos')
@section('header', 'Media Gallery & Video Uploads')

@section('content')
    <!-- Upload Box -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Upload Images or Videos</h2>
                <p class="text-xs text-slate-500">Supports JPG, PNG, WebP, GIF and MP4, WebM, MOV (up to 100MB per file)</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-700">
                <span class="px-2.5 py-1 rounded bg-slate-100">{{ $stats['images'] }} Images</span>
                <span class="px-2.5 py-1 rounded bg-slate-100">{{ $stats['videos'] }} Videos</span>
                <span class="px-2.5 py-1 rounded bg-slate-100">{{ $stats['total_size_mb'] }} MB</span>
                <form method="POST" action="{{ route('admin.optimize.images') }}" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').textContent='Compressing...';">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition">
                        Compress All Images (ضغط الصور)
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.optimize.assets') }}" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').textContent='Minifying...';">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold transition">
                        Compress Styles (ضغط الستايل)
                    </button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Select Files *</label>
                <input type="file" name="files[]" multiple required accept="image/*,video/mp4,video/webm,video/quicktime"
                       class="w-full text-xs text-slate-700 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-500/20 file:text-emerald-700 hover:file:bg-emerald-500/30">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Link to Project (optional)</label>
                <select name="project_id" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                    <option value="">â€” General Media â€”</option>
                    @foreach($projects as $proj)
                        <option value="{{ $proj->id }}">{{ $proj->title['en'] ?? 'Project #' . $proj->id }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="w-full py-2 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition">
                    Upload Media
                </button>
            </div>
        </form>
    </div>

    <!-- Filter Tabs -->
    <div class="flex gap-2 mb-5 text-xs">
        <a href="{{ route('admin.media.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('type') ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">All</a>
        <a href="{{ route('admin.media.index', ['type' => 'image']) }}" class="px-3 py-1.5 rounded-lg {{ request('type') === 'image' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">Images</a>
        <a href="{{ route('admin.media.index', ['type' => 'video']) }}" class="px-3 py-1.5 rounded-lg {{ request('type') === 'video' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">Videos</a>
    </div>

    <!-- Media Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($items as $item)
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl overflow-hidden flex flex-col">
                <div class="h-44 bg-slate-50 flex items-center justify-center overflow-hidden">
                    @if($item->type === 'video')
                        <video controls preload="metadata" playsinline class="w-full h-full object-cover bg-black">
                            <source src="{{ $item->url }}" type="{{ $item->mime_type }}">
                        </video>
                    @else
                        <a href="{{ $item->url }}" target="_blank" class="w-full h-full">
                            <img src="{{ $item->url }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover hover:scale-105 transition">
                        </a>
                    @endif
                </div>
                <div class="p-3 flex-1 flex flex-col justify-between gap-2">
                    <div>
                        <div class="text-xs font-medium text-slate-900 truncate">{{ $item->title ?: 'Untitled' }}</div>
                        <div class="text-[11px] text-slate-500">
                            {{ strtoupper($item->type) }} â€¢ {{ $item->human_size }}
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200 text-xs">
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $item->url }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy URL', 1500)"
                                class="text-emerald-600 hover:underline">Copy URL</button>
                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this file?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white shadow-sm border border-slate-200 rounded-xl p-10 text-center text-slate-500 text-sm">
                No media uploaded yet.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
@endsection

