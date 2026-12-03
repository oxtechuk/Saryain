<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use App\Models\Project;
use App\Services\PerformanceOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = MediaItem::query()->with('project')->latest();

        if ($request->filled('type') && in_array($request->type, ['image', 'video'], true)) {
            $query->where('type', $request->type);
        }

        $items = $query->paginate(24)->withQueryString();
        $projects = Project::query()->orderBy('id', 'desc')->get(['id', 'title']);

        $stats = [
            'images' => MediaItem::where('type', 'image')->count(),
            'videos' => MediaItem::where('type', 'video')->count(),
            'total_size_mb' => round(MediaItem::sum('size_bytes') / 1048576, 2),
        ];

        $optimizerStatus = app(PerformanceOptimizer::class)->getStatus();

        return view('admin.media.index', compact('items', 'projects', 'stats', 'optimizerStatus'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime', 'max:102400'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'title' => ['nullable', 'string', 'max:200'],
        ]);

        $optimizer = app(PerformanceOptimizer::class);

        foreach ($request->file('files') as $file) {
            $mime = (string) $file->getClientMimeType();
            $isVideo = Str::startsWith($mime, 'video/');
            $folder = $isVideo ? 'media/videos' : 'media/images';
            $ext = strtolower($file->guessExtension() ?: ($isVideo ? 'mp4' : 'jpg'));
            $path = $file->storeAs($folder, Str::uuid().'.'.$ext, 'public');
            $absPath = storage_path('app/public/'.$path);

            if (! $isVideo) {
                $optimizer->compressImageFile($absPath);
            }

            $sizeBytes = is_file($absPath) ? (filesize($absPath) ?: $file->getSize()) : $file->getSize();

            MediaItem::create([
                'title' => $request->input('title') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'type' => $isVideo ? 'video' : 'image',
                'disk' => 'public',
                'path' => $path,
                'mime_type' => $mime,
                'size_bytes' => $sizeBytes,
                'project_id' => $request->input('project_id') ?: null,
            ]);
        }

        return back()->with('success', 'Media uploaded successfully.');
    }

    public function destroy(MediaItem $media): RedirectResponse
    {
        Storage::disk($media->disk ?: 'public')->delete($media->path);
        $media->delete();

        return back()->with('success', 'Media item deleted.');
    }
}
