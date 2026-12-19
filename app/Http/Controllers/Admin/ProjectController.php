<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use App\Models\Project;
use App\Models\ServiceItem;
use App\Services\PerformanceOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::query()->orderBy('sort_order')->orderByDesc('id');

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $projects = $query->paginate(12)->withQueryString();
        $categories = $this->dynamicCategories();

        return view('admin.projects.index', compact('projects', 'categories'));
    }

    public function create(): View
    {
        $project = new Project([
            'category' => ServiceItem::query()->value('slug') ?? '',
            'status' => 'completed',
            'year' => (int) date('Y'),
            'is_published' => true,
            'lat' => 25.2048,
            'lng' => 55.2708,
        ]);
        $categories = $this->dynamicCategories();

        return view('admin.projects.form', compact('project', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? ($data['title']['en'] ?? 'project'));

        $project = Project::create($data);
        $this->handleUploads($request, $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        $categories = $this->dynamicCategories();

        return view('admin.projects.form', compact('project', 'categories'));
    }

    protected function dynamicCategories(): array
    {
        $fromServices = ServiceItem::query()->orderBy('sort_order')->pluck('slug')->all();
        $fromProjects = Project::query()->distinct()->pluck('category')->filter()->all();

        return array_values(array_unique(array_merge($fromServices, $fromProjects)));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request, $project->id);
        if (! empty($data['slug']) && $data['slug'] !== $project->slug) {
            $data['slug'] = $this->uniqueSlug($data['slug'], $project->id);
        } else {
            unset($data['slug']);
        }

        $project->update($data);
        $this->handleUploads($request, $project);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted.');
    }

    public function duplicate(Project $project): RedirectResponse
    {
        $copy = $project->replicate(['views_count']);
        $copy->slug = $this->uniqueSlug($project->slug.'-copy');
        $title = $project->title ?? ['en' => 'Project', 'ar' => 'مشروع'];
        $copy->title = [
            'en' => ($title['en'] ?? 'Project').' (Copy)',
            'ar' => ($title['ar'] ?? 'مشروع').' (نسخة)',
        ];
        $copy->is_published = false;
        $copy->featured = false;
        $copy->views_count = 0;
        $copy->save();

        return redirect()->route('admin.projects.edit', $copy)
            ->with('success', 'Project duplicated as a draft.');
    }

    public function removeMedia(Request $request, Project $project): RedirectResponse
    {
        $type = $request->string('media_type')->toString();
        $index = (int) $request->input('index');

        if ($type === 'gallery') {
            $gallery = $project->gallery ?? [];
            if (isset($gallery[$index])) {
                $path = $gallery[$index];
                if (! Str::startsWith($path, ['http://', 'https://', '/'])) {
                    Storage::disk('public')->delete($path);
                }
                array_splice($gallery, $index, 1);
                $project->update(['gallery' => array_values($gallery)]);
            }
        } elseif ($type === 'video') {
            $videos = $project->videos ?? [];
            if (isset($videos[$index])) {
                $url = $videos[$index]['url'] ?? '';
                if ($url && ! Str::startsWith($url, ['http://', 'https://', '/'])) {
                    Storage::disk('public')->delete($url);
                }
                array_splice($videos, $index, 1);
                $project->update(['videos' => array_values($videos)]);
            }
        }

        return back()->with('success', 'Media item removed.');
    }

    protected function validateProject(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'slug' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:60'],
            'status' => ['required', 'in:completed,ongoing'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'sort_order' => ['nullable', 'integer'],
            'emirate' => ['nullable', 'string', 'max:60'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'capacity' => ['nullable', 'string', 'max:120'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'title_en' => ['required', 'string', 'max:250'],
            'title_ar' => ['nullable', 'string', 'max:250'],
            'summary_en' => ['required', 'string', 'max:1000'],
            'summary_ar' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['required', 'string'],
            'description_ar' => ['nullable', 'string'],
            'type_en' => ['nullable', 'string', 'max:200'],
            'type_ar' => ['nullable', 'string', 'max:200'],
            'city_en' => ['required', 'string', 'max:200'],
            'city_ar' => ['nullable', 'string', 'max:200'],
            'scope_en' => ['nullable', 'string', 'max:500'],
            'scope_ar' => ['nullable', 'string', 'max:500'],
            'system_en' => ['nullable', 'string', 'max:1000'],
            'system_ar' => ['nullable', 'string', 'max:1000'],
            'solution_en' => ['nullable', 'string', 'max:1000'],
            'solution_ar' => ['nullable', 'string', 'max:1000'],
            'standards_en' => ['nullable', 'string', 'max:1000'],
            'standards_ar' => ['nullable', 'string', 'max:1000'],
            'cover_file' => ['nullable', 'image', 'max:8192'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'gallery_files.*' => ['nullable', 'image', 'max:8192'],
            'video_files.*' => ['nullable', 'mimetypes:video/mp4,video/webm,video/quicktime,video/x-msvideo', 'max:102400'],
            'video_embed_url' => ['nullable', 'url', 'max:500'],
            'video_embed_title' => ['nullable', 'string', 'max:200'],
        ], $this->validationMessages(), $this->validationAttributes());

        return [
            'slug' => $validated['slug'] ?? null,
            'category' => $validated['category'],
            'status' => $validated['status'],
            'featured' => $request->boolean('featured'),
            'is_published' => $request->boolean('is_published', true),
            'year' => $validated['year'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'emirate' => $validated['emirate'] ?? null,
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'capacity' => $validated['capacity'] ?? null,
            'client_name' => $validated['client_name'] ?? null,
            'title' => ['en' => $validated['title_en'], 'ar' => $validated['title_ar'] ?: $validated['title_en']],
            'summary' => ['en' => $validated['summary_en'], 'ar' => $validated['summary_ar'] ?: $validated['summary_en']],
            'description' => ['en' => $validated['description_en'], 'ar' => $validated['description_ar'] ?: $validated['description_en']],
            'type' => ['en' => $validated['type_en'] ?? '', 'ar' => $validated['type_ar'] ?? ($validated['type_en'] ?? '')],
            'city' => ['en' => $validated['city_en'], 'ar' => $validated['city_ar'] ?: $validated['city_en']],
            'scope' => ['en' => $validated['scope_en'] ?? '', 'ar' => $validated['scope_ar'] ?? ($validated['scope_en'] ?? '')],
            'system' => ['en' => $validated['system_en'] ?? '', 'ar' => $validated['system_ar'] ?? ($validated['system_en'] ?? '')],
            'solution' => ['en' => $validated['solution_en'] ?? '', 'ar' => $validated['solution_ar'] ?? ($validated['solution_en'] ?? '')],
            'standards' => ['en' => $validated['standards_en'] ?? '', 'ar' => $validated['standards_ar'] ?? ($validated['standards_en'] ?? '')],
        ];
    }

    /**
     * Arabic validation messages so the admin can see exactly what is missing or wrong.
     *
     * @return array<string, string>
     */
    protected function validationMessages(): array
    {
        return [
            'required' => 'ناقص — حقل «:attribute» مطلوب لازم تملاه.',
            'string' => 'حقل «:attribute» لازم يكون نص.',
            'integer' => 'حقل «:attribute» لازم يكون رقم صحيح.',
            'numeric' => 'حقل «:attribute» لازم يكون رقم.',
            'in' => 'القيمة المختارة في «:attribute» غير صحيحة.',
            'url' => 'حقل «:attribute» لازم يكون رابط صحيح يبدأ بـ https://',
            'image' => 'الملف في «:attribute» لازم يكون صورة (JPG / PNG / WebP).',
            'mimetypes' => 'الملف في «:attribute» لازم يكون فيديو MP4 / WebM / MOV.',
            'between.numeric' => 'حقل «:attribute» لازم يكون بين :min و :max.',
            'min.numeric' => 'حقل «:attribute» لازم يكون :min أو أكثر.',
            'max.numeric' => 'حقل «:attribute» لازم يكون :max أو أقل.',
            'max.string' => 'حقل «:attribute» أطول من المسموح (:max حرف كحد أقصى).',
            'max.file' => 'الملف في «:attribute» حجمه كبير (الحد الأقصى :max كيلوبايت).',
        ];
    }

    /**
     * Human-readable field names used inside validation messages.
     *
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'slug' => 'Slug',
            'category' => 'Category / التصنيف',
            'status' => 'Status / الحالة',
            'year' => 'Year / السنة',
            'emirate' => 'Emirate / الإمارة',
            'lat' => 'Latitude / خط العرض',
            'lng' => 'Longitude / خط الطول',
            'capacity' => 'Capacity / القدرة',
            'client_name' => 'Client Name / اسم العميل',
            'title_en' => 'Title (EN) / العنوان بالإنجليزي',
            'title_ar' => 'Title (AR) / العنوان بالعربي',
            'summary_en' => 'Summary (EN) / الملخص بالإنجليزي',
            'summary_ar' => 'Summary (AR) / الملخص بالعربي',
            'description_en' => 'Description (EN) / الوصف بالإنجليزي',
            'description_ar' => 'Description (AR) / الوصف بالعربي',
            'city_en' => 'City (EN) / المدينة بالإنجليزي',
            'city_ar' => 'City (AR) / المدينة بالعربي',
            'type_en' => 'Type (EN)',
            'type_ar' => 'Type (AR)',
            'scope_en' => 'Scope (EN)',
            'scope_ar' => 'Scope (AR)',
            'system_en' => 'System (EN)',
            'system_ar' => 'System (AR)',
            'solution_en' => 'Solution (EN)',
            'solution_ar' => 'Solution (AR)',
            'standards_en' => 'Standards (EN)',
            'standards_ar' => 'Standards (AR)',
            'cover_file' => 'Cover Image / صورة الغلاف',
            'cover_url' => 'Cover Image URL / رابط صورة الغلاف',
            'gallery_files.*' => 'Gallery Photos / صور المعرض',
            'video_files.*' => 'Videos / الفيديوهات',
            'video_embed_url' => 'Video URL / رابط الفيديو',
            'video_embed_title' => 'Video Title / عنوان الفيديو',
        ];
    }

    protected function handleUploads(Request $request, Project $project): void
    {
        $optimizer = app(PerformanceOptimizer::class);

        if ($request->hasFile('cover_file')) {
            $file = $request->file('cover_file');
            $ext = strtolower($file->guessExtension() ?: 'jpg');
            $path = $file->storeAs('projects/covers', Str::uuid().'.'.$ext, 'public');
            $absPath = storage_path('app/public/'.$path);
            $optimizer->compressImageFile($absPath);
            $sizeBytes = is_file($absPath) ? (filesize($absPath) ?: $file->getSize()) : $file->getSize();
            $project->update(['cover' => $path]);
            MediaItem::create([
                'title' => ($project->title['en'] ?? 'Project').' - Cover',
                'type' => 'image',
                'disk' => 'public',
                'path' => $path,
                'mime_type' => $file->getClientMimeType(),
                'size_bytes' => $sizeBytes,
                'project_id' => $project->id,
            ]);
        } elseif ($request->filled('cover_url')) {
            $project->update(['cover' => $request->string('cover_url')->toString()]);
        }

        if ($request->hasFile('gallery_files')) {
            $gallery = $project->gallery ?? [];
            foreach ($request->file('gallery_files') as $file) {
                $ext = strtolower($file->guessExtension() ?: 'jpg');
                $path = $file->storeAs('projects/gallery', Str::uuid().'.'.$ext, 'public');
                $absPath = storage_path('app/public/'.$path);
                $optimizer->compressImageFile($absPath);
                $sizeBytes = is_file($absPath) ? (filesize($absPath) ?: $file->getSize()) : $file->getSize();
                $gallery[] = $path;
                MediaItem::create([
                    'title' => ($project->title['en'] ?? 'Project').' - Gallery',
                    'type' => 'image',
                    'disk' => 'public',
                    'path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'size_bytes' => $sizeBytes,
                    'project_id' => $project->id,
                ]);
            }
            $project->update(['gallery' => $gallery]);
        }

        $videos = $project->videos ?? [];
        if ($request->hasFile('video_files')) {
            foreach ($request->file('video_files') as $file) {
                $ext = strtolower($file->guessExtension() ?: 'mp4');
                $path = $file->storeAs('projects/videos', Str::uuid().'.'.$ext, 'public');
                $videos[] = [
                    'url' => $path,
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'type' => 'upload',
                ];
                MediaItem::create([
                    'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'type' => 'video',
                    'disk' => 'public',
                    'path' => $path,
                    'mime_type' => $file->getClientMimeType(),
                    'size_bytes' => $file->getSize(),
                    'project_id' => $project->id,
                ]);
            }
        }

        if ($request->filled('video_embed_url')) {
            $embedUrl = $request->string('video_embed_url')->toString();
            $videos[] = [
                'url' => $embedUrl,
                'title' => $request->input('video_embed_title') ?: 'Project Video',
                'type' => Str::contains($embedUrl, 'vimeo') ? 'vimeo' : 'youtube',
            ];
        }

        if ($request->hasFile('video_files') || $request->filled('video_embed_url')) {
            $project->update(['videos' => $videos]);
        }
    }

    protected function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (Project::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
