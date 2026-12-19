@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'New Project')
@section('header', $project->exists ? 'Edit Project: ' . ($project->title['en'] ?? $project->slug) : 'Create New Project')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .field-badge { display:inline-block; margin-inline-start:.35rem; padding:0 .4rem; border-radius:9999px; font-size:10px; font-weight:600; line-height:1.1rem; vertical-align:middle; }
        .field-badge-required { background:#ffe4e6; color:#be123c; }
        .field-badge-optional { background:#f1f5f9; color:#64748b; }
        .field-invalid { border-color:#e11d48 !important; background:#fff1f2 !important; box-shadow:0 0 0 2px rgba(225,29,72,.15); }
        .field-error-msg { margin-top:.25rem; font-size:11px; color:#e11d48; font-weight:500; }
        .tab-error-dot { display:inline-flex; align-items:center; justify-content:center; min-width:1.1rem; height:1.1rem; margin-inline-start:.35rem; padding:0 .25rem; border-radius:9999px; background:#e11d48; color:#fff; font-size:10px; }
    </style>
@endpush

@section('hide_global_errors', '1')

@section('content')
<div class="max-w-6xl">
    <!-- Required / Optional legend -->
    <div class="mb-4 px-4 py-3 rounded-xl bg-sky-50 border border-sky-200 text-xs text-sky-900 flex flex-wrap items-center gap-x-4 gap-y-1" dir="rtl">
        <span class="font-semibold">دليل الحقول:</span>
        <span><span class="field-badge field-badge-required">مطلوب</span> لازم يتملى قبل الحفظ</span>
        <span><span class="field-badge field-badge-optional">اختياري</span> ممكن تسيبه فاضي</span>
        <span class="text-sky-700">الحقول المطلوبة كلها في تبويب «1. Basic &amp; Bilingual». لو الحقل العربي فاضي هيتنسخ من الإنجليزي تلقائياً.</span>
    </div>

    <!-- Missing / invalid fields summary (filled by JS) -->
    <div id="formErrorSummary" class="{{ $errors->any() ? '' : 'hidden' }} mb-4 px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 text-sm" dir="rtl" role="alert">
        <p class="font-semibold mb-2">⚠️ مينفعش يتحفظ — في حقول ناقصة أو غلط (اضغط على أي حقل عشان تروحله):</p>
        <ul id="formErrorList" class="list-disc pr-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

    <!-- Tab Navigation -->
    <div class="flex flex-wrap gap-2 mb-5 border-b border-slate-200 pb-3" id="projectTabs">
        <button type="button" data-tab="basic" class="tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-600 text-white">1. Basic &amp; Bilingual</button>
        <button type="button" data-tab="map" class="tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">2. OpenStreetMap Location</button>
        <button type="button" data-tab="media" class="tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">3. Photos &amp; Videos</button>
        <button type="button" data-tab="specs" class="tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">4. Technical Specs</button>
    </div>

    <form id="projectForm" method="POST"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          enctype="multipart/form-data" novalidate
          class="space-y-6">
        @csrf
        @if($project->exists)
            @method('PUT')
        @endif

        <!-- TAB 1: Basic & Bilingual -->
        <div class="tab-panel space-y-6" data-panel="basic">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Classification &amp; Visibility</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Category</label>
                        <input type="text" name="category" list="categoryOptions" value="{{ old('category', $project->category) }}" required
                               placeholder="Select or type category"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                        <datalist id="categoryOptions">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Status</label>
                        <select name="status" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                            <option value="completed" @selected(old('status', $project->status) === 'completed')>Completed</option>
                            <option value="ongoing" @selected(old('status', $project->status) === 'ongoing')>Ongoing</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Year</label>
                        <input type="number" name="year" min="1990" max="2100" value="{{ old('year', $project->year) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Slug (auto-generated)</label>
                        <input type="text" id="slugInput" name="slug" value="{{ old('slug', $project->slug) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Capacity / Scale</label>
                        <input type="text" name="capacity" value="{{ old('capacity', $project->capacity) }}" placeholder="e.g. 450 kWp"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Client Name</label>
                        <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div class="flex items-end gap-6 pb-2">
                        <label class="flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" name="featured" value="1" @checked(old('featured', $project->featured)) class="rounded bg-slate-50 border-slate-300 text-emerald-500">
                            Featured on Home
                        </label>
                        <label class="flex items-center gap-2 text-xs text-slate-700">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->exists ? $project->is_published : true)) class="rounded bg-slate-50 border-slate-300 text-emerald-500">
                            Published in API
                        </label>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Bilingual Content (English &amp; Arabic)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Title (EN)</label>
                        <input type="text" id="titleEnInput" name="title_en" value="{{ old('title_en', $project->title['en'] ?? '') }}" required
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Title (AR)</label>
                        <input type="text" dir="rtl" name="title_ar" value="{{ old('title_ar', $project->title['ar'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Summary (EN)</label>
                        <textarea name="summary_en" rows="2" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('summary_en', $project->summary['en'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Summary (AR)</label>
                        <textarea dir="rtl" name="summary_ar" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('summary_ar', $project->summary['ar'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Description (EN)</label>
                        <textarea name="description_en" rows="4" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('description_en', $project->description['en'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Description (AR)</label>
                        <textarea dir="rtl" name="description_ar" rows="4" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('description_ar', $project->description['ar'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">City (EN)</label>
                        <input type="text" id="cityEnInput" name="city_en" value="{{ old('city_en', $project->city['en'] ?? '') }}" required
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">City (AR)</label>
                        <input type="text" dir="rtl" name="city_ar" value="{{ old('city_ar', $project->city['ar'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: OpenStreetMap Location Picker -->
        <div class="tab-panel hidden space-y-4" data-panel="map">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">OpenStreetMap Location Picker</h2>
                        <p class="text-xs text-slate-500">Search any address via OpenStreetMap Nominatim, click a quick city preset, or drag the pin.</p>
                    </div>
                    <button type="button" id="geoBtn" class="px-3 py-1.5 rounded-lg bg-sky-500/20 border border-sky-500/30 text-sky-700 text-xs hover:bg-sky-500/30">
                        Use My Location
                    </button>
                </div>

                <!-- Nominatim Search + Presets -->
                <div class="flex flex-wrap gap-2">
                    <input type="text" id="osmSearchInput" placeholder="Search OpenStreetMap (e.g. Business Bay, Dubai)..."
                           class="flex-1 min-w-[220px] px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    <button type="button" id="osmSearchBtn" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs">
                        Search Map
                    </button>
                </div>
                <div class="flex flex-wrap gap-1.5 text-[11px]" id="cityPresets">
                    <button type="button" data-lat="25.2048" data-lng="55.2708" data-emirate="dubai" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Dubai</button>
                    <button type="button" data-lat="24.4539" data-lng="54.3773" data-emirate="abu-dhabi" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Abu Dhabi</button>
                    <button type="button" data-lat="25.3463" data-lng="55.4209" data-emirate="sharjah" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Sharjah</button>
                    <button type="button" data-lat="25.4052" data-lng="55.5136" data-emirate="ajman" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Ajman</button>
                    <button type="button" data-lat="24.7136" data-lng="46.6753" data-emirate="riyadh" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Riyadh</button>
                    <button type="button" data-lat="30.0444" data-lng="31.2357" data-emirate="cairo" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-700 text-slate-700">Cairo</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Emirate / Region</label>
                        <input type="text" id="emirateInput" name="emirate" value="{{ old('emirate', $project->emirate) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Latitude</label>
                        <input type="text" id="latInput" name="lat" value="{{ old('lat', $project->lat ?? 25.2048) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Longitude</label>
                        <input type="text" id="lngInput" name="lng" value="{{ old('lng', $project->lng ?? 55.2708) }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                </div>
                <div id="mapPicker" class="h-80 rounded-lg border border-slate-300 z-0"></div>
            </div>
        </div>

        <!-- TAB 3: Drag & Drop Photos & Videos -->
        <div class="tab-panel hidden space-y-6" data-panel="media">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-5">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Cover Image, Gallery &amp; Video Uploads</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="drop-zone border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-xl p-4 text-center transition">
                        <label class="block text-xs font-medium text-slate-700 mb-2">Cover Image (1400×800 recommended)</label>
                        <input type="file" id="coverFileInput" name="cover_file" accept="image/*" class="w-full text-xs text-slate-500">
                        <div id="coverPreview" class="mt-3 flex justify-center">
                            @if($project->cover_url)
                                <img src="{{ $project->cover_url }}" class="h-28 rounded-lg object-cover border border-slate-300">
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Or Cover Image URL</label>
                        <input type="text" name="cover_url" value="{{ old('cover_url', $project->cover) }}" placeholder="https://..."
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                </div>

                <div class="drop-zone border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-xl p-5 transition">
                    <label class="block text-xs font-medium text-slate-700 mb-2">Gallery Photos (Drag &amp; Drop or Select Multiple)</label>
                    <input type="file" id="galleryFilesInput" name="gallery_files[]" accept="image/*" multiple class="w-full text-xs text-slate-500">
                    <div id="galleryPreview" class="mt-3 grid grid-cols-3 sm:grid-cols-6 gap-2"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-200">
                    <div class="drop-zone border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-xl p-4 transition">
                        <label class="block text-xs font-medium text-slate-700 mb-2">Upload Videos (MP4 / WebM / MOV, up to 100MB)</label>
                        <input type="file" id="videoFilesInput" name="video_files[]" accept="video/mp4,video/webm,video/quicktime" multiple class="w-full text-xs text-slate-500">
                        <div id="videoPreview" class="mt-3 space-y-2 text-xs text-slate-700"></div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs text-slate-500">Or Add External Video URL (YouTube / Vimeo / MP4)</label>
                        <input type="url" name="video_embed_url" placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                        <input type="text" name="video_embed_title" placeholder="Video title (optional)"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: Technical Specs -->
        <div class="tab-panel hidden space-y-4" data-panel="specs">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Type (EN)</label>
                    <input type="text" name="type_en" value="{{ old('type_en', $project->type['en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Type (AR)</label>
                    <input type="text" dir="rtl" name="type_ar" value="{{ old('type_ar', $project->type['ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Scope (EN)</label>
                    <input type="text" name="scope_en" value="{{ old('scope_en', $project->scope['en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Scope (AR)</label>
                    <input type="text" dir="rtl" name="scope_ar" value="{{ old('scope_ar', $project->scope['ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">System (EN)</label>
                    <input type="text" name="system_en" value="{{ old('system_en', $project->system['en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">System (AR)</label>
                    <input type="text" dir="rtl" name="system_ar" value="{{ old('system_ar', $project->system['ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Solution (EN)</label>
                    <input type="text" name="solution_en" value="{{ old('solution_en', $project->solution['en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Solution (AR)</label>
                    <input type="text" dir="rtl" name="solution_ar" value="{{ old('solution_ar', $project->solution['ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Standards (EN)</label>
                    <input type="text" name="standards_en" value="{{ old('standards_en', $project->standards['en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Standards (AR)</label>
                    <input type="text" dir="rtl" name="standards_ar" value="{{ old('standards_ar', $project->standards['ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
            </div>
        </div>

        <!-- Upload Progress Bar -->
        <div id="uploadProgressWrap" class="hidden bg-white shadow-sm border border-slate-200 rounded-xl p-4">
            <div class="flex justify-between text-xs text-slate-700 mb-1.5">
                <span>Uploading project &amp; media...</span>
                <span id="uploadProgressPct">0%</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div id="uploadProgressBar" class="h-full bg-emerald-500 transition-all" style="width:0%"></div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" id="submitBtn" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition">
                {{ $project->exists ? 'Save Changes' : 'Create Project' }}
            </button>
            <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm">
                Cancel
            </a>
        </div>
    </form>

    @if($project->exists && (count($project->gallery ?? []) || count($project->videos ?? [])))
        <div class="mt-8 bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-6">
            @if(count($project->gallery_urls))
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">Existing Gallery Images</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-3">
                        @foreach($project->gallery_urls as $idx => $imgUrl)
                            <div class="relative rounded-lg overflow-hidden border border-slate-300">
                                <img src="{{ $imgUrl }}" class="w-full h-28 object-cover">
                                <form method="POST" action="{{ route('admin.projects.media.remove', $project) }}" class="absolute top-1.5 right-1.5">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="media_type" value="gallery">
                                    <input type="hidden" name="index" value="{{ $idx }}">
                                    <button type="submit" class="px-2 py-0.5 rounded bg-rose-600 text-white text-[10px]">✕</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(count($project->video_urls))
                <div>
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">Existing Project Videos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($project->video_urls as $idx => $vid)
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-medium text-slate-800">{{ $vid['title'] ?? 'Video #' . ($idx + 1) }}</span>
                                    <form method="POST" action="{{ route('admin.projects.media.remove', $project) }}">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="media_type" value="video">
                                        <input type="hidden" name="index" value="{{ $idx }}">
                                        <button type="submit" class="text-xs text-rose-600 hover:underline">Remove</button>
                                    </form>
                                </div>
                                @if(($vid['type'] ?? 'upload') === 'upload')
                                    <video controls preload="metadata" playsinline class="w-full rounded max-h-56 bg-black"><source src="{{ $vid['url'] }}"></video>
                                @else
                                    <a href="{{ $vid['url'] }}" target="_blank" class="text-xs text-emerald-600 hover:underline break-all">{{ $vid['url'] }}</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // 1. Tabs + Leaflet invalidateSize when Map tab opens
    let mapInitialized = false;
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');
    const emirateInput = document.getElementById('emirateInput');
    const initLat = parseFloat(latInput.value) || 25.2048;
    const initLng = parseFloat(lngInput.value) || 55.2708;

    const map = L.map('mapPicker').setView([initLat, initLng], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    let marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

    function setPin(lat, lng, zoom = 12) {
        marker.setLatLng([lat, lng]);
        map.setView([lat, lng], zoom);
        latInput.value = Number(lat).toFixed(6);
        lngInput.value = Number(lng).toFixed(6);
    }

    marker.on('dragend', e => {
        const p = e.target.getLatLng();
        latInput.value = p.lat.toFixed(6);
        lngInput.value = p.lng.toFixed(6);
    });
    map.on('click', e => setPin(e.latlng.lat, e.latlng.lng, map.getZoom()));

    function switchTab(target) {
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.className = b.dataset.tab === target
                ? 'tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-600 text-white'
                : 'tab-btn px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200';
        });
        document.querySelectorAll('.tab-panel').forEach(p => {
            p.classList.toggle('hidden', p.dataset.panel !== target);
        });
        if (target === 'map') setTimeout(() => map.invalidateSize(), 100);
    }

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    // 2. OpenStreetMap Nominatim Geocoding Search
    document.getElementById('osmSearchBtn').addEventListener('click', async () => {
        const q = document.getElementById('osmSearchInput').value.trim();
        if (!q) return;
        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (data && data[0]) {
            setPin(parseFloat(data[0].lat), parseFloat(data[0].lon), 13);
        } else {
            alert('Location not found on OpenStreetMap.');
        }
    });

    // 3. City Presets & Geolocation
    document.querySelectorAll('#cityPresets button').forEach(b => {
        b.addEventListener('click', () => {
            setPin(parseFloat(b.dataset.lat), parseFloat(b.dataset.lng), 11);
            if (emirateInput && b.dataset.emirate) emirateInput.value = b.dataset.emirate;
        });
    });

    document.getElementById('geoBtn').addEventListener('click', () => {
        if (!navigator.geolocation) return alert('Geolocation not supported.');
        navigator.geolocation.getCurrentPosition(pos => setPin(pos.coords.latitude, pos.coords.longitude, 14));
    });

    // 4. Auto-Slug from Title EN (only on new projects)
    const slugInput = document.getElementById('slugInput');
    const titleEnInput = document.getElementById('titleEnInput');
    @if(!$project->exists)
    titleEnInput.addEventListener('input', () => {
        if (!slugInput.dataset.manual) {
            slugInput.value = titleEnInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        }
    });
    slugInput.addEventListener('input', () => { slugInput.dataset.manual = '1'; });
    @endif

    // 5. Live Previews for Cover, Gallery, Videos
    document.getElementById('coverFileInput').addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('coverPreview').innerHTML = `<img src="${URL.createObjectURL(file)}" class="h-28 rounded-lg object-cover border border-emerald-500">`;
    });

    document.getElementById('galleryFilesInput').addEventListener('change', e => {
        const wrap = document.getElementById('galleryPreview');
        wrap.innerHTML = '';
        [...e.target.files].forEach(f => {
            wrap.insertAdjacentHTML('beforeend', `<img src="${URL.createObjectURL(f)}" class="h-20 w-full rounded object-cover border border-slate-300">`);
        });
    });

    document.getElementById('videoFilesInput').addEventListener('change', e => {
        const wrap = document.getElementById('videoPreview');
        wrap.innerHTML = '';
        [...e.target.files].forEach(f => {
            const mb = (f.size / 1048576).toFixed(1);
            wrap.insertAdjacentHTML('beforeend', `<div class="p-2 rounded bg-slate-50 border border-slate-200">${f.name} (${mb} MB)</div>`);
        });
    });

    // 6. Required / Optional badges (driven by the `required` attribute)
    const projectForm = document.getElementById('projectForm');
    const fieldSelector = 'input:not([type=hidden]):not([type=checkbox]), select, textarea';

    projectForm.querySelectorAll('label.block').forEach(label => {
        const field = label.parentElement.querySelector(fieldSelector);
        if (!field) return;
        label.dataset.text = label.textContent.trim();
        const badge = document.createElement('span');
        badge.className = 'field-badge ' + (field.required ? 'field-badge-required' : 'field-badge-optional');
        badge.textContent = field.required ? 'مطلوب' : 'اختياري';
        label.appendChild(badge);
    });

    // 7. Error display: marks fields, counts errors per tab, lists them in the summary box
    function fieldLabel(field) {
        const label = field.parentElement.querySelector('label.block');
        return (label && label.dataset.text) || field.placeholder || field.name;
    }

    function clearFieldError(field) {
        field.classList.remove('field-invalid');
        const msg = field.parentElement.querySelector('.field-error-msg[data-for="' + field.name + '"]');
        if (msg) msg.remove();
    }

    function showErrors(errors) {
        projectForm.querySelectorAll('.field-invalid').forEach(f => f.classList.remove('field-invalid'));
        projectForm.querySelectorAll('.field-error-msg').forEach(m => m.remove());
        document.querySelectorAll('.tab-error-dot').forEach(d => d.remove());

        const summary = document.getElementById('formErrorSummary');
        const list = document.getElementById('formErrorList');
        list.innerHTML = '';
        const tabCounts = {};
        let firstTab = null;

        Object.entries(errors).forEach(([key, messages]) => {
            const name = key.replace(/\.\d+$/, '[]');
            const field = projectForm.querySelector('[name="' + name + '"]');
            const message = Array.isArray(messages) ? messages[0] : messages;
            const li = document.createElement('li');

            if (!field) {
                li.textContent = message;
                list.appendChild(li);
                return;
            }

            const panel = field.closest('.tab-panel');
            const tab = panel ? panel.dataset.panel : null;
            const tabBtn = tab ? document.querySelector('.tab-btn[data-tab="' + tab + '"]') : null;
            if (tab) {
                tabCounts[tab] = (tabCounts[tab] || 0) + 1;
                firstTab = firstTab || tab;
            }

            field.classList.add('field-invalid');
            const msg = document.createElement('p');
            msg.className = 'field-error-msg';
            msg.dataset.for = field.name;
            msg.textContent = message;
            field.insertAdjacentElement('afterend', msg);

            const link = document.createElement('a');
            link.href = '#';
            link.className = 'underline hover:text-rose-950';
            link.textContent = (tabBtn ? tabBtn.textContent.trim() + ' ← ' : '') + fieldLabel(field) + ': ' + message;
            link.addEventListener('click', ev => {
                ev.preventDefault();
                if (tab) switchTab(tab);
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => field.focus(), 300);
            });
            li.appendChild(link);
            list.appendChild(li);
        });

        Object.entries(tabCounts).forEach(([tab, count]) => {
            const btn = document.querySelector('.tab-btn[data-tab="' + tab + '"]');
            if (btn) btn.insertAdjacentHTML('beforeend', '<span class="tab-error-dot">' + count + '</span>');
        });

        summary.classList.remove('hidden');
        if (firstTab) switchTab(firstTab);
        summary.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function collectClientErrors() {
        const errors = {};
        projectForm.querySelectorAll(fieldSelector).forEach(field => {
            if (field.required && !field.value.trim()) {
                errors[field.name] = ['ناقص — الحقل ده مطلوب لازم تملاه'];
            } else if (field.value && !field.checkValidity()) {
                errors[field.name] = [field.validationMessage];
            }
        });
        return errors;
    }

    projectForm.querySelectorAll(fieldSelector).forEach(field => {
        field.addEventListener('input', () => clearFieldError(field));
        field.addEventListener('change', () => clearFieldError(field));
    });

    const serverErrors = @json($errors->toArray());
    if (Object.keys(serverErrors).length) {
        showErrors(serverErrors);
    }

    // 8. Submit: client-side check first, then Upload Progress Bar via XHR when files are attached
    projectForm.addEventListener('submit', function (e) {
        const clientErrors = collectClientErrors();
        if (Object.keys(clientErrors).length) {
            e.preventDefault();
            showErrors(clientErrors);
            return;
        }
        document.getElementById('formErrorSummary').classList.add('hidden');

        const hasFiles = document.getElementById('videoFilesInput').files.length > 0 || document.getElementById('galleryFilesInput').files.length > 0;
        if (!hasFiles) return;
        e.preventDefault();
        const xhr = new XMLHttpRequest();
        const wrap = document.getElementById('uploadProgressWrap');
        const bar = document.getElementById('uploadProgressBar');
        const pct = document.getElementById('uploadProgressPct');
        const submitBtn = document.getElementById('submitBtn');
        wrap.classList.remove('hidden');
        submitBtn.disabled = true;

        xhr.upload.addEventListener('progress', ev => {
            if (ev.lengthComputable) {
                const p = Math.round((ev.loaded / ev.total) * 100);
                bar.style.width = p + '%';
                pct.textContent = p + '%';
            }
        });
        const resetUploadUi = () => {
            submitBtn.disabled = false;
            wrap.classList.add('hidden');
            bar.style.width = '0%';
            pct.textContent = '0%';
        };
        xhr.onload = () => {
            if (xhr.status >= 200 && xhr.status < 400) {
                window.location.href = xhr.responseURL || '{{ route('admin.projects.index') }}';
                return;
            }
            resetUploadUi();
            if (xhr.status === 422) {
                let payload = {};
                try { payload = JSON.parse(xhr.responseText); } catch (err) {}
                showErrors(payload.errors || { _form: [payload.message || 'البيانات غير صحيحة.'] });
            } else if (xhr.status === 413) {
                showErrors({ _form: ['حجم الملفات المرفوعة أكبر من المسموح على السيرفر. قلل عدد/حجم الصور أو الفيديوهات وجرب تاني.'] });
            } else {
                showErrors({ _form: ['حصل خطأ في السيرفر (' + xhr.status + '). جرب تاني أو كلم الدعم الفني.'] });
            }
        };
        xhr.onerror = () => {
            resetUploadUi();
            showErrors({ _form: ['انقطع الاتصال أثناء الرفع. اتأكد من النت وجرب تاني.'] });
        };
        xhr.open(this.method, this.action);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.send(new FormData(this));
    });
</script>
@endpush

