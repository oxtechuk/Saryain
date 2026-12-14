@extends('layouts.admin')

@section('title', 'Home Page Content')
@section('header', 'Home Page Content & Hero CMS (إدارة محتوى الصفحة الرئيسية)')

@section('header-actions')
    <a href="{{ route('home') }}" target="_blank"
       class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
        Preview Home Page &nearr;
    </a>
@endsection

@section('content')
<div class="max-w-6xl">
    <!-- Tab Navigation -->
    <div class="flex flex-wrap gap-2 mb-5 border-b border-slate-200 pb-3" id="cmsTabs">
        <button type="button" data-tab="hero" class="cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-600 text-white">
            1. Hero Media &amp; Texts (الهيرو: صورة / سلايدر / فيديو)
        </button>
        <button type="button" data-tab="stats" class="cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">
            2. Stats Strip (شريط الأرقام والإحصائيات)
        </button>
        <button type="button" data-tab="sections" class="cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">
            3. Sections Copy (الخدمات، الخريطة، المشاريع)
        </button>
        <button type="button" data-tab="cta" class="cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">
            4. Bottom CTA Banner (بانر التواصل السفلي)
        </button>
        <button type="button" data-tab="faq" class="cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200">
            5. SEO FAQs (الأسئلة الشائعة)
        </button>
    </div>

    <form id="homeCmsForm" method="POST" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- ==================== TAB 1: HERO MEDIA & TEXTS ==================== -->
        <div class="cms-panel space-y-6" data-panel="hero">
            <!-- Hero Mode Selector -->
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-5">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Hero Background Type (نوع خلفية الهيرو)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Choose whether the top Hero displays a single image, an animated multi-image slider, or a looping background video.</p>
                </div>

                @php $heroMode = old('hero_mode', $cms['hero_mode'] ?? 'image'); @endphp
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3" id="heroModeCards">
                    <label class="mode-card cursor-pointer rounded-xl border-2 p-4 transition {{ $heroMode === 'image' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300' }}">
                        <div class="flex items-center gap-2.5">
                            <input type="radio" name="hero_mode" value="image" @checked($heroMode === 'image') class="text-emerald-600">
                            <span class="text-sm font-semibold text-slate-900">Single Image (صورة ثابتة)</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">One high-impact hero photo with smooth zoom effect.</p>
                    </label>

                    <label class="mode-card cursor-pointer rounded-xl border-2 p-4 transition {{ $heroMode === 'slider' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300' }}">
                        <div class="flex items-center gap-2.5">
                            <input type="radio" name="hero_mode" value="slider" @checked($heroMode === 'slider') class="text-emerald-600">
                            <span class="text-sm font-semibold text-slate-900">Image Slider (سلايدر صور متحرك)</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">Multiple slides with optional per-slide title/text, arrows &amp; dots.</p>
                    </label>

                    <label class="mode-card cursor-pointer rounded-xl border-2 p-4 transition {{ $heroMode === 'video' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300' }}">
                        <div class="flex items-center gap-2.5">
                            <input type="radio" name="hero_mode" value="video" @checked($heroMode === 'video') class="text-emerald-600">
                            <span class="text-sm font-semibold text-slate-900">Background Video (فيديو خلفية)</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">Autoplay muted looping MP4 / WebM video behind hero copy.</p>
                    </label>
                </div>

                <!-- 1A. Single Image / Poster Box -->
                <div id="modeBoxImage" class="pt-4 border-t border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-semibold text-slate-800">Hero Image / Video Poster (صورة الهيرو الرئيسية أو غلاف الفيديو)</label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                        <div class="md:col-span-2 space-y-2">
                            <input type="text" name="hero_bg" value="{{ old('hero_bg', $settings['hero_bg'] ?? '') }}" placeholder="Paste image URL or upload file below..."
                                   class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                            <input type="file" name="hero_bg_file" accept="image/*" class="w-full text-xs text-slate-600">
                        </div>
                        <div>
                            @if(!empty($settings['hero_bg']))
                                <img src="{{ \App\Models\Project::resolveMediaUrl($settings['hero_bg']) }}" alt="Hero preview" class="h-24 w-full rounded-lg object-cover border border-slate-300">
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 1B. Slider Box -->
                <div id="modeBoxSlider" class="pt-4 border-t border-slate-200 space-y-4 {{ $heroMode === 'slider' ? '' : 'hidden' }}">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xs font-semibold text-slate-800">Hero Slider Slides (شرائح السلايدر)</h3>
                            <p class="text-[11px] text-slate-500">Upload multiple photos at once. Leave a slide's title/tagline blank to use the main Hero text below, or fill them to change text per slide!</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="text-xs text-slate-600">Slide Speed (sec):</label>
                            <input type="number" name="hero_slider_interval" min="2" max="20" value="{{ old('hero_slider_interval', $cms['hero_slider_interval'] ?? 5) }}"
                                   class="w-20 px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                        </div>
                    </div>

                    @if(!empty($cms['hero_slides']))
                        <div class="space-y-3" id="existingSlidesList">
                            @foreach($cms['hero_slides'] as $idx => $slide)
                                <div class="slide-item p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                                    <div class="md:col-span-3">
                                        <img src="{{ \App\Models\Project::resolveMediaUrl($slide['image'] ?? '') }}" class="h-24 w-full rounded-lg object-cover border border-slate-300">
                                        <input type="hidden" name="existing_slides[{{ $idx }}][image]" value="{{ $slide['image'] }}">
                                        <div class="flex items-center justify-between mt-2 text-[11px]">
                                            <span class="font-semibold text-slate-600">Slide #{{ $idx + 1 }}</span>
                                            <button type="button" onclick="this.closest('.slide-item').remove()" class="text-rose-600 hover:underline font-medium">Remove &times;</button>
                                        </div>
                                    </div>
                                    <div class="md:col-span-9 grid grid-cols-1 md:grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-0.5">Slide Title (EN — optional)</label>
                                            <input type="text" name="existing_slides[{{ $idx }}][title_en]" value="{{ $slide['title']['en'] ?? '' }}" placeholder="Uses main Hero Title if empty"
                                                   class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-0.5">عنوان الشريحة (AR — اختياري)</label>
                                            <input type="text" dir="rtl" name="existing_slides[{{ $idx }}][title_ar]" value="{{ $slide['title']['ar'] ?? '' }}" placeholder="يستخدم العنوان الرئيسي إن تُرك فارغاً"
                                                   class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-0.5">Slide Tagline (EN — optional)</label>
                                            <input type="text" name="existing_slides[{{ $idx }}][tagline_en]" value="{{ $slide['tagline']['en'] ?? '' }}"
                                                   class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-slate-500 mb-0.5">وصف الشريحة (AR — اختياري)</label>
                                            <input type="text" dir="rtl" name="existing_slides[{{ $idx }}][tagline_ar]" value="{{ $slide['tagline']['ar'] ?? '' }}"
                                                   class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="p-4 rounded-xl border-2 border-dashed border-emerald-300 bg-emerald-50/40 space-y-3">
                        <label class="block text-xs font-semibold text-slate-800">+ Add New Slider Photos (رفع صور جديدة للسلايدر — يمكنك اختيار عدة صور معاً)</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="file" name="new_slide_files[]" accept="image/*" multiple class="w-full text-xs text-slate-700">
                            <input type="text" name="new_slide_url" placeholder="Or paste external slide image URL (https://...)"
                                   class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                            <input type="text" name="new_slide_title_en" placeholder="Optional caption title (EN) for first new slide" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                            <input type="text" dir="rtl" name="new_slide_title_ar" placeholder="عنوان اختياري (عربي) للشريحة الجديدة" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 text-xs">
                        </div>
                    </div>
                </div>

                <!-- 1C. Video Box -->
                <div id="modeBoxVideo" class="pt-4 border-t border-slate-200 space-y-3 {{ $heroMode === 'video' ? '' : 'hidden' }}">
                    <label class="block text-xs font-semibold text-slate-800">Hero Background Video — MP4 / WebM (فيديو خلفية الهيرو)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <div class="space-y-2">
                            <input type="text" name="hero_video" value="{{ old('hero_video', $cms['hero_video'] ?? '') }}" placeholder="Paste direct .mp4 / .webm URL or upload file below..."
                                   class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                            <input type="file" id="heroVideoFile" name="hero_video_file" accept="video/mp4,video/webm,video/quicktime" class="w-full text-xs text-slate-600">
                            <p class="text-[11px] text-slate-500">Plays automatically muted in a continuous loop. Tip: keep short (10–25s, 720p/1080p) for instant load.</p>
                        </div>
                        <div>
                            @if(!empty($cms['hero_video']))
                                <video controls preload="metadata" playsinline class="w-full max-h-40 rounded-lg bg-slate-900 border border-slate-300">
                                    <source src="{{ \App\Models\Project::resolveMediaUrl($cms['hero_video']) }}">
                                </video>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Main Bilingual Texts & CTA Buttons -->
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Hero Main Heading, Subtitle &amp; Buttons (نصوص وأزرار الهيرو)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Hero Main Title (EN)</label>
                        <input type="text" name="texts[hero_title][en]" value="{{ old('texts.hero_title.en', $cms['texts']['hero_title']['en'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان الهيرو الرئيسي (AR)</label>
                        <input type="text" dir="rtl" name="texts[hero_title][ar]" value="{{ old('texts.hero_title.ar', $cms['texts']['hero_title']['ar'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Hero Subtitle / Tagline (EN)</label>
                        <textarea name="texts[hero_tagline][en]" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('texts.hero_tagline.en', $cms['texts']['hero_tagline']['en'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">الوصف الفرعي تحت العنوان (AR)</label>
                        <textarea dir="rtl" name="texts[hero_tagline][ar]" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('texts.hero_tagline.ar', $cms['texts']['hero_tagline']['ar'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-3 border-t border-slate-200">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Primary Button Text (EN)</label>
                        <input type="text" name="texts[hero_btn1][en]" value="{{ old('texts.hero_btn1.en', $cms['texts']['hero_btn1']['en'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">نص الزر الأول (AR)</label>
                        <input type="text" dir="rtl" name="texts[hero_btn1][ar]" value="{{ old('texts.hero_btn1.ar', $cms['texts']['hero_btn1']['ar'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Primary Button Link</label>
                        <input type="text" name="hero_btn1_link" value="{{ old('hero_btn1_link', $cms['hero_btn1_link'] ?? '#services') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Secondary Button Text (EN)</label>
                        <input type="text" name="texts[hero_btn2][en]" value="{{ old('texts.hero_btn2.en', $cms['texts']['hero_btn2']['en'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">نص الزر الثاني (AR)</label>
                        <input type="text" dir="rtl" name="texts[hero_btn2][ar]" value="{{ old('texts.hero_btn2.ar', $cms['texts']['hero_btn2']['ar'] ?? '') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Secondary Button Link</label>
                        <input type="text" name="hero_btn2_link" value="{{ old('hero_btn2_link', $cms['hero_btn2_link'] ?? '#map') }}"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: STATS COUNTER STRIP ==================== -->
        <div class="cms-panel hidden space-y-4" data-panel="stats">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Home Stats Bar — 4 Counters (شريط الإحصائيات تحت الهيرو)</h2>
                <div class="space-y-4">
                    @foreach($cms['stats'] as $i => $st)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-1">Stat #{{ $i + 1 }} Number / Value (EN)</label>
                                <input type="text" name="stats[{{ $i }}][value_en]" value="{{ old("stats.$i.value_en", $st['value_en'] ?? '') }}"
                                       class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-sm font-bold">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-1">الرقم / القيمة #{{ $i + 1 }} (AR)</label>
                                <input type="text" dir="rtl" name="stats[{{ $i }}][value_ar]" value="{{ old("stats.$i.value_ar", $st['value_ar'] ?? '') }}"
                                       class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-sm font-bold">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-1">Label (EN)</label>
                                <input type="text" name="stats[{{ $i }}][label_en]" value="{{ old("stats.$i.label_en", $st['label_en'] ?? '') }}"
                                       class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-500 mb-1">الوصف تحت الرقم (AR)</label>
                                <input type="text" dir="rtl" name="stats[{{ $i }}][label_ar]" value="{{ old("stats.$i.label_ar", $st['label_ar'] ?? '') }}"
                                       class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: HOME SECTIONS COPY ==================== -->
        <div class="cms-panel hidden space-y-6" data-panel="sections">
            <!-- Services Intro -->
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                    <h2 class="text-sm font-semibold text-slate-900">Services Section Intro (قسم الخدمات في الرئيسية)</h2>
                    <a href="{{ route('admin.services.index') }}" class="text-xs text-emerald-600 hover:underline font-medium">
                        Edit Service Cards &amp; Images (تعديل بطاقات وصور الخدمات) &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Eyebrow Small Title (EN)</label>
                        <input type="text" name="texts[svc_eyebrow][en]" value="{{ $cms['texts']['svc_eyebrow']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">العنوان الصغير (AR)</label>
                        <input type="text" dir="rtl" name="texts[svc_eyebrow][ar]" value="{{ $cms['texts']['svc_eyebrow']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Section Heading (EN)</label>
                        <input type="text" name="texts[svc_title][en]" value="{{ $cms['texts']['svc_title']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان قسم الخدمات (AR)</label>
                        <input type="text" dir="rtl" name="texts[svc_title][ar]" value="{{ $cms['texts']['svc_title']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Intro Paragraph (EN)</label>
                        <textarea name="texts[svc_text][en]" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">{{ $cms['texts']['svc_text']['en'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">وصف قسم الخدمات (AR)</label>
                        <textarea dir="rtl" name="texts[svc_text][ar]" rows="3" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">{{ $cms['texts']['svc_text']['ar'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Interactive Map & Latest Projects Headings -->
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Map &amp; Featured Projects Headings (عناوين الخريطة وأحدث المشاريع)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Map Eyebrow (EN)</label>
                        <input type="text" name="texts[map_eyebrow][en]" value="{{ $cms['texts']['map_eyebrow']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">العنوان الصغير للخريطة (AR)</label>
                        <input type="text" dir="rtl" name="texts[map_eyebrow][ar]" value="{{ $cms['texts']['map_eyebrow']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Map Main Heading (EN)</label>
                        <input type="text" name="texts[map_title][en]" value="{{ $cms['texts']['map_title']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان الخريطة التفاعلية (AR)</label>
                        <input type="text" dir="rtl" name="texts[map_title][ar]" value="{{ $cms['texts']['map_title']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Featured Projects Eyebrow (EN)</label>
                        <input type="text" name="texts[latest_eyebrow][en]" value="{{ $cms['texts']['latest_eyebrow']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">العنوان الصغير للمشاريع (AR)</label>
                        <input type="text" dir="rtl" name="texts[latest_eyebrow][ar]" value="{{ $cms['texts']['latest_eyebrow']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Featured Projects Heading (EN)</label>
                        <input type="text" name="texts[latest_title][en]" value="{{ $cms['texts']['latest_title']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان أحدث المشاريع (AR)</label>
                        <input type="text" dir="rtl" name="texts[latest_title][ar]" value="{{ $cms['texts']['latest_title']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">"View All Projects" Link Text (EN)</label>
                        <input type="text" name="texts[latest_all][en]" value="{{ $cms['texts']['latest_all']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">نص رابط "كل المشاريع" (AR)</label>
                        <input type="text" dir="rtl" name="texts[latest_all][ar]" value="{{ $cms['texts']['latest_all']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 4: BOTTOM CTA BANNER ==================== -->
        <div class="cms-panel hidden space-y-4" data-panel="cta">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Bottom Call-To-Action Banner (بانر التواصل السفلي: صورة + كتابة)</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center pb-3 border-b border-slate-200">
                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-xs font-semibold text-slate-700">CTA Background Image (صورة خلفية البانر)</label>
                        <input type="text" name="cta_bg" value="{{ old('cta_bg', $settings['cta_bg'] ?? '') }}" placeholder="Paste image URL or upload file below..."
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                        <input type="file" name="cta_bg_file" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        @if(!empty($settings['cta_bg']))
                            <img src="{{ \App\Models\Project::resolveMediaUrl($settings['cta_bg']) }}" alt="CTA preview" class="h-24 w-full rounded-lg object-cover border border-slate-300">
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">CTA Heading (EN)</label>
                        <input type="text" name="texts[cta_title][en]" value="{{ $cms['texts']['cta_title']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان البانر السفلي (AR)</label>
                        <input type="text" dir="rtl" name="texts[cta_title][ar]" value="{{ $cms['texts']['cta_title']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">CTA Subtitle (EN)</label>
                        <textarea name="texts[cta_text][en]" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">{{ $cms['texts']['cta_text']['en'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">النص الفرعي للبانر (AR)</label>
                        <textarea dir="rtl" name="texts[cta_text][ar]" rows="2" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">{{ $cms['texts']['cta_text']['ar'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">CTA Button Text (EN)</label>
                        <input type="text" name="texts[cta_btn][en]" value="{{ $cms['texts']['cta_btn']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">نص زر البانر (AR)</label>
                        <input type="text" dir="rtl" name="texts[cta_btn][ar]" value="{{ $cms['texts']['cta_btn']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">CTA Button Link</label>
                        <input type="text" name="cta_btn_link" value="{{ old('cta_btn_link', $cms['cta_btn_link'] ?? '/contact') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 5: SEO FAQ ACCORDION ==================== -->
        <div class="cms-panel hidden space-y-4" data-panel="faq">
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-3">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">SEO Frequently Asked Questions (الأسئلة الشائعة للسيو)</h2>
                        <p class="text-xs text-slate-500">Displayed on the Home Page and injected automatically as Google <code>FAQPage</code> structured data.</p>
                    </div>
                    <button type="button" id="addFaqBtn" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs">
                        + Add Question (إضافة سؤال)
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-3 border-b border-slate-200">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">FAQ Eyebrow (EN)</label>
                        <input type="text" name="texts[faq_eyebrow][en]" value="{{ $cms['texts']['faq_eyebrow']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">العنوان الصغير للأسئلة (AR)</label>
                        <input type="text" dir="rtl" name="texts[faq_eyebrow][ar]" value="{{ $cms['texts']['faq_eyebrow']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">FAQ Section Title (EN)</label>
                        <input type="text" name="texts[faq_title][en]" value="{{ $cms['texts']['faq_title']['en'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">عنوان قسم الأسئلة الشائعة (AR)</label>
                        <input type="text" dir="rtl" name="texts[faq_title][ar]" value="{{ $cms['texts']['faq_title']['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm">
                    </div>
                </div>

                <div id="faqItemsList" class="space-y-4">
                    @foreach(($cms['faqs'] ?? []) as $fi => $fq)
                        <div class="faq-row p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-700">Question #{{ $fi + 1 }}</span>
                                <button type="button" onclick="this.closest('.faq-row').remove()" class="text-xs text-rose-600 hover:underline">Remove &times;</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <input type="text" name="faqs[{{ $fi }}][q_en]" value="{{ $fq['q_en'] ?? '' }}" placeholder="Question (EN)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs font-medium">
                                <input type="text" dir="rtl" name="faqs[{{ $fi }}][q_ar]" value="{{ $fq['q_ar'] ?? '' }}" placeholder="السؤال (عربي)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs font-medium">
                                <textarea name="faqs[{{ $fi }}][a_en]" rows="2" placeholder="Answer (EN)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs">{{ $fq['a_en'] ?? '' }}</textarea>
                                <textarea dir="rtl" name="faqs[{{ $fi }}][a_ar]" rows="2" placeholder="الإجابة (عربي)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs">{{ $fq['a_ar'] ?? '' }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" id="saveCmsBtn" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition cursor-pointer">
                Save Home Page Content (حفظ التغييرات)
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Tabs switcher
    document.querySelectorAll('.cms-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;
            document.querySelectorAll('.cms-tab').forEach(b => {
                b.className = b === btn
                    ? 'cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-600 text-white'
                    : 'cms-tab px-4 py-2 rounded-lg text-xs font-semibold bg-white shadow-sm text-slate-700 border border-slate-200';
            });
            document.querySelectorAll('.cms-panel').forEach(p => {
                p.classList.toggle('hidden', p.dataset.panel !== target);
            });
        });
    });

    // Hero Mode dynamic boxes
    const sliderBox = document.getElementById('modeBoxSlider');
    const videoBox = document.getElementById('modeBoxVideo');
    document.querySelectorAll('input[name="hero_mode"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const val = radio.value;
            sliderBox.classList.toggle('hidden', val !== 'slider');
            videoBox.classList.toggle('hidden', val !== 'video');
            document.querySelectorAll('.mode-card').forEach(card => {
                const checked = card.querySelector('input[name="hero_mode"]').checked;
                card.className = 'mode-card cursor-pointer rounded-xl border-2 p-4 transition ' +
                    (checked ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300');
            });
        });
    });
    // Add new FAQ row dynamically
    let faqIdx = {{ count($cms['faqs'] ?? []) }};
    document.getElementById('addFaqBtn')?.addEventListener('click', () => {
        const i = faqIdx++;
        document.getElementById('faqItemsList').insertAdjacentHTML('beforeend', `
            <div class="faq-row p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-emerald-700">New Question</span>
                    <button type="button" onclick="this.closest('.faq-row').remove()" class="text-xs text-rose-600 hover:underline">Remove &times;</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input type="text" name="faqs[${i}][q_en]" placeholder="Question (EN)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs font-medium">
                    <input type="text" dir="rtl" name="faqs[${i}][q_ar]" placeholder="السؤال (عربي)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs font-medium">
                    <textarea name="faqs[${i}][a_en]" rows="2" placeholder="Answer (EN)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs"></textarea>
                    <textarea dir="rtl" name="faqs[${i}][a_ar]" rows="2" placeholder="الإجابة (عربي)" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs"></textarea>
                </div>
            </div>`);
    });
</script>
@endpush
