@extends('layouts.admin')

@section('title', 'Google & Meta Integrations')
@section('header', 'Google, Meta & Site Settings')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl">
    <form method="POST" action="{{ route('admin.integrations.update') }}" enctype="multipart/form-data" class="lg:col-span-2 space-y-6">
        @csrf

        <!-- SEO Settings -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">SEO &amp; Search Engine Meta Tags</h2>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">SEO Meta Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $settings['seo_title'] ?? '') }}"
                           placeholder="e.g. Syrian Solution â€” Solar & Electrical Engineering UAE"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">SEO Meta Description</label>
                    <textarea name="seo_description" rows="2" placeholder="Short description for Google search results (150-160 chars)..."
                              class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">{{ old('seo_description', $settings['seo_description'] ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">SEO Keywords (comma separated)</label>
                        <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords'] ?? '') }}"
                               placeholder="solar energy, electrical contracting, dubai"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Social Share (OG Image) Upload or URL</label>
                        <input type="text" name="seo_og_image" value="{{ old('seo_og_image', $settings['seo_og_image'] ?? '') }}" placeholder="https://..." class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                        <input type="file" name="seo_og_image_file" accept="image/*" class="w-full text-xs text-slate-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Favicon & Dashboard Appearance -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Logos, Favicon &amp; Dashboard Branding</h2>
            <div class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200/80 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-800">Full Horizontal Logo — Website &amp; Dashboard (لوجو كامل عرضي للموقع والداشبورد)</label>
                        <p class="text-[11px] text-slate-500">PNG, SVG, or WebP with transparent background recommended. Used automatically in Header, Footer, Dashboard Sidebar &amp; Login.</p>
                    </div>
                    @if(!empty($settings['logo_url']))
                        <img src="{{ \App\Models\Project::resolveMediaUrl($settings['logo_url']) }}" alt="Site Logo" class="h-12 max-w-[220px] w-auto rounded bg-white p-1.5 object-contain border border-slate-200 shadow-xs">
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input type="text" name="logo_url" value="{{ old('logo_url', $settings['logo_url'] ?? '') }}" placeholder="Upload below or paste URL..." class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-900">
                    <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.webp,.svg,.gif,image/*" class="w-full text-xs text-slate-600">
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-700 cursor-pointer select-none">
                    <input type="checkbox" name="logo_full_width" value="1" @checked(old('logo_full_width', ($settings['logo_full_width'] ?? '1')) != '0') class="rounded border-slate-300 text-emerald-600">
                    <span>Display as Full Horizontal Logo (hide brand text beside logo in header &amp; footer — عرض كلوجو عرضي كامل بدون نص)</span>
                </label>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Site Favicon (.ico / .png / .svg)</label>
                    <input type="text" name="favicon_url" value="{{ old('favicon_url', $settings['favicon_url'] ?? '') }}" placeholder="URL or upload" class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="favicon_file" accept=".ico,.png,.svg,.webp" class="w-full text-xs text-slate-500">
                    @if(!empty($settings['favicon_url']))
                        <img src="{{ \App\Models\Project::resolveMediaUrl($settings['favicon_url']) }}" class="mt-2 h-8 w-8 rounded object-contain bg-slate-50 p-1 border border-slate-300">
                    @endif
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Dashboard Logo Override (optional — defaults to main logo)</label>
                    <input type="text" name="dashboard_logo" value="{{ old('dashboard_logo', $settings['dashboard_logo'] ?? '') }}" placeholder="Leave empty to use horizontal logo" class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="dashboard_logo_file" accept=".png,.jpg,.jpeg,.webp,.svg,.gif,image/*" class="w-full text-xs text-slate-500">
                    @if(!empty($settings['dashboard_logo']))
                        <img src="{{ \App\Models\Project::resolveMediaUrl($settings['dashboard_logo']) }}" class="mt-2 h-10 max-w-[180px] w-auto rounded object-contain bg-slate-50 p-1 border border-slate-300">
                    @endif
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Dashboard Background Image</label>
                    <input type="text" name="dashboard_bg" value="{{ old('dashboard_bg', $settings['dashboard_bg'] ?? '') }}" placeholder="URL or upload" class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="dashboard_bg_file" accept="image/*" class="w-full text-xs text-slate-500">
                    @if(!empty($settings['dashboard_bg']))
                        <img src="{{ \App\Models\Project::resolveMediaUrl($settings['dashboard_bg']) }}" class="mt-2 h-12 w-full rounded object-cover border border-slate-300">
                    @endif
                </div>
            </div>
        </div>

        <!-- Google Integrations -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Google Analytics 4, Tag Manager &amp; Search Console</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">GA4 Measurement ID</label>
                    <input type="text" name="google_ga4_id" value="{{ old('google_ga4_id', $settings['google_ga4_id'] ?? '') }}"
                           placeholder="G-XXXXXXXXXX"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Google Tag Manager ID</label>
                    <input type="text" name="google_gtm_id" value="{{ old('google_gtm_id', $settings['google_gtm_id'] ?? '') }}"
                           placeholder="GTM-XXXXXXX"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Google Search Console Verification Code</label>
                <input type="text" name="google_search_console" value="{{ old('google_search_console', $settings['google_search_console'] ?? '') }}"
                       placeholder="google-site-verification content value"
                       class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
        </div>

        <!-- Meta (Facebook) Integrations -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">Meta Pixel &amp; Conversions API (CAPI)</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Meta Pixel ID</label>
                    <input type="text" name="meta_pixel_id" value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}"
                           placeholder="123456789012345"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Test Event Code (optional)</label>
                    <input type="text" name="meta_test_event_code" value="{{ old('meta_test_event_code', $settings['meta_test_event_code'] ?? '') }}"
                           placeholder="TEST12345"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Meta Conversions API Access Token (server-side Lead events)</label>
                <textarea name="meta_capi_token" rows="2" placeholder="EAAG..."
                          class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">{{ old('meta_capi_token', $settings['meta_capi_token'] ?? '') }}</textarea>
                <p class="text-[11px] text-slate-500 mt-1">Stored securely on server; never exposed in public <code>/api/config</code>.</p>
            </div>
        </div>

        <!-- General SiteKit Settings -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">General SiteKit Config &amp; Branding</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Brand Name (EN)</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Syrian Solution') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Brand Name (AR)</label>
                    <input type="text" dir="rtl" name="site_name_ar" value="{{ old('site_name_ar', $settings['site_name_ar'] ?? '') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Brand Subtitle</label>
                    <input type="text" name="brand_sub" value="{{ old('brand_sub', $settings['brand_sub'] ?? 'A2Z ELECTRICAL') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Default Language</label>
                    <select name="default_lang" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                        <option value="en" @selected(($settings['default_lang'] ?? 'en') === 'en')>English</option>
                        <option value="ar" @selected(($settings['default_lang'] ?? 'en') === 'ar')>Arabic</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">WhatsApp Number (for Floating Widget)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                           placeholder="e.g. +971501234567"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Office Address (EN)</label>
                    <input type="text" name="office_address_en" value="{{ old('office_address_en', $settings['office_address_en'] ?? 'United Arab Emirates') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Office Address (AR)</label>
                    <input type="text" dir="rtl" name="office_address_ar" value="{{ old('office_address_ar', $settings['office_address_ar'] ?? 'Ø§Ù„Ø¥Ù…Ø§Ø±Ø§Øª Ø§Ù„Ø¹Ø±Ø¨ÙŠØ© Ø§Ù„Ù…ØªØ­Ø¯Ø©') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Office Latitude</label>
                    <input type="text" id="officeLat" name="office_lat" value="{{ old('office_lat', $settings['office_lat'] ?? '25.2048') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Office Longitude</label>
                    <input type="text" id="officeLng" name="office_lng" value="{{ old('office_lng', $settings['office_lng'] ?? '55.2708') }}"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                </div>
            </div>

            <div>
                <label class="block text-xs text-slate-500 mb-1.5">Pick Office Location on OpenStreetMap</label>
                <div id="officeMap" class="h-52 rounded-lg border border-slate-300 z-0"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-200">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Hero Background Image (URL or Upload)</label>
                    <input type="text" name="hero_bg" value="{{ old('hero_bg', $settings['hero_bg'] ?? '') }}" placeholder="https://..." class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="hero_bg_file" accept="image/*" class="w-full text-xs text-slate-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">CTA Band Background Image (URL or Upload)</label>
                    <input type="text" name="cta_bg" value="{{ old('cta_bg', $settings['cta_bg'] ?? '') }}" placeholder="https://..." class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="cta_bg_file" accept="image/*" class="w-full text-xs text-slate-500">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">About Page Image (URL or Upload)</label>
                    <input type="text" name="about_image" value="{{ old('about_image', $settings['about_image'] ?? '') }}" placeholder="https://..." class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 mb-1.5">
                    <input type="file" name="about_image_file" accept="image/*" class="w-full text-xs text-slate-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-200">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Hero Title Override (EN)</label>
                    <input type="text" name="hero_title_en" value="{{ old('hero_title_en', $settings['hero_title_en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Hero Title Override (AR)</label>
                    <input type="text" dir="rtl" name="hero_title_ar" value="{{ old('hero_title_ar', $settings['hero_title_ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Hero Subtitle Override (EN)</label>
                    <input type="text" name="hero_subtitle_en" value="{{ old('hero_subtitle_en', $settings['hero_subtitle_en'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Hero Subtitle Override (AR)</label>
                    <input type="text" dir="rtl" name="hero_subtitle_ar" value="{{ old('hero_subtitle_ar', $settings['hero_subtitle_ar'] ?? '') }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
            </div>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition">
            Save Integrations &amp; Settings
        </button>
    </form>

    <!-- React Integration Guide Card -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 space-y-4 h-fit">
        <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-200 pb-3">React Frontend Integration</h2>
        <p class="text-xs text-slate-500 leading-relaxed">
            Your React app can fetch GA4, GTM, and Meta Pixel IDs automatically from:
        </p>
        <pre class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-[11px] text-emerald-700 overflow-x-auto">GET {{ url('/api/config') }}</pre>
        <p class="text-xs text-slate-500 leading-relaxed">
            And send page views / project views to:
        </p>
        <pre class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-[11px] text-sky-700 overflow-x-auto">POST {{ url('/api/analytics/track') }}
{
  "path": "/projects/dubai-solar",
  "project_slug": "dubai-solar",
  "lang": "en"
}</pre>
        <p class="text-xs text-slate-500 leading-relaxed">
            When a visitor submits a contact form to <code class="text-slate-800">POST /api/enquiries</code>, Laravel automatically logs the conversion and fires a server-side <strong>Meta CAPI Lead</strong> event.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const oLat = document.getElementById('officeLat');
    const oLng = document.getElementById('officeLng');
    const latVal = parseFloat(oLat.value) || 25.2048;
    const lngVal = parseFloat(oLng.value) || 55.2708;
    const oMap = L.map('officeMap').setView([latVal, lngVal], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(oMap);
    const oMarker = L.marker([latVal, lngVal], { draggable: true }).addTo(oMap);
    oMarker.on('dragend', e => {
        const p = e.target.getLatLng();
        oLat.value = p.lat.toFixed(6);
        oLng.value = p.lng.toFixed(6);
    });
    oMap.on('click', e => {
        oMarker.setLatLng(e.latlng);
        oLat.value = e.latlng.lat.toFixed(6);
        oLng.value = e.latlng.lng.toFixed(6);
    });
</script>
@endpush

