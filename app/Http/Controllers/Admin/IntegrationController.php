<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\PerformanceOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IntegrationController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::getAllMap();

        return view('admin.integrations.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:150'],
            'site_name_ar' => ['nullable', 'string', 'max:150'],
            'brand_sub' => ['nullable', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:250'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'whatsapp_number' => ['nullable', 'string', 'max:60'],
            'office_address_en' => ['nullable', 'string', 'max:250'],
            'office_address_ar' => ['nullable', 'string', 'max:250'],
            'office_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'office_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'default_lang' => ['nullable', 'in:en,ar'],
            'hero_title_en' => ['nullable', 'string', 'max:250'],
            'hero_title_ar' => ['nullable', 'string', 'max:250'],
            'hero_subtitle_en' => ['nullable', 'string', 'max:500'],
            'hero_subtitle_ar' => ['nullable', 'string', 'max:500'],
            'about_title_en' => ['nullable', 'string', 'max:250'],
            'about_title_ar' => ['nullable', 'string', 'max:250'],
            'about_text_en' => ['nullable', 'string', 'max:2000'],
            'about_text_ar' => ['nullable', 'string', 'max:2000'],
            'logo_url' => ['nullable', 'string', 'max:500'],
            'logo_full_width' => ['nullable', 'boolean'],
            'hero_bg' => ['nullable', 'string', 'max:500'],
            'cta_bg' => ['nullable', 'string', 'max:500'],
            'about_image' => ['nullable', 'string', 'max:500'],
            'logo_file' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg,gif', 'max:4096'],
            'hero_bg_file' => ['nullable', 'image', 'max:8192'],
            'cta_bg_file' => ['nullable', 'image', 'max:8192'],
            'about_image_file' => ['nullable', 'image', 'max:8192'],
            'favicon_url' => ['nullable', 'string', 'max:500'],
            'favicon_file' => ['nullable', 'file', 'mimes:ico,png,svg,webp,jpg,jpeg', 'max:2048'],
            'dashboard_logo' => ['nullable', 'string', 'max:500'],
            'dashboard_logo_file' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg,gif', 'max:4096'],
            'dashboard_bg' => ['nullable', 'string', 'max:500'],
            'dashboard_bg_file' => ['nullable', 'image', 'max:8192'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:350'],
            'seo_keywords' => ['nullable', 'string', 'max:500'],
            'seo_og_image' => ['nullable', 'string', 'max:500'],
            'seo_og_image_file' => ['nullable', 'image', 'max:4096'],
            'google_ga4_id' => ['nullable', 'string', 'max:60'],
            'google_gtm_id' => ['nullable', 'string', 'max:60'],
            'google_search_console' => ['nullable', 'string', 'max:250'],
            'meta_pixel_id' => ['nullable', 'string', 'max:60'],
            'meta_capi_token' => ['nullable', 'string', 'max:500'],
            'meta_test_event_code' => ['nullable', 'string', 'max:60'],
        ]);

        $optimizer = app(PerformanceOptimizer::class);

        foreach ([
            'logo_file' => 'logo_url',
            'hero_bg_file' => 'hero_bg',
            'cta_bg_file' => 'cta_bg',
            'about_image_file' => 'about_image',
            'favicon_file' => 'favicon_url',
            'dashboard_logo_file' => 'dashboard_logo',
            'dashboard_bg_file' => 'dashboard_bg',
            'seo_og_image_file' => 'seo_og_image',
        ] as $fileField => $settingKey) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'png');
                $storedPath = $file->storeAs('site', Str::uuid().'.'.$ext, 'public');
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $optimizer->compressImageFile(storage_path('app/public/'.$storedPath));
                }
                $validated[$settingKey] = $storedPath;
            }
        }

        $validated['logo_full_width'] = $request->boolean('logo_full_width') ? '1' : '0';

        if (! empty($validated['google_search_console']) && preg_match('/content=["\']([^"\']+)["\']/i', $validated['google_search_console'], $m)) {
            $validated['google_search_console'] = $m[1];
        }

        $groups = [
            'site_name' => 'general',
            'site_name_ar' => 'general',
            'brand_sub' => 'general',
            'site_tagline' => 'general',
            'contact_email' => 'general',
            'contact_phone' => 'general',
            'whatsapp_number' => 'general',
            'office_address_en' => 'general',
            'office_address_ar' => 'general',
            'office_lat' => 'general',
            'office_lng' => 'general',
            'default_lang' => 'general',
            'hero_title_en' => 'content',
            'hero_title_ar' => 'content',
            'hero_subtitle_en' => 'content',
            'hero_subtitle_ar' => 'content',
            'about_title_en' => 'content',
            'about_title_ar' => 'content',
            'about_text_en' => 'content',
            'about_text_ar' => 'content',
            'logo_url' => 'branding',
            'logo_full_width' => 'branding',
            'hero_bg' => 'branding',
            'cta_bg' => 'branding',
            'about_image' => 'branding',
            'favicon_url' => 'branding',
            'dashboard_logo' => 'branding',
            'dashboard_bg' => 'branding',
            'seo_title' => 'seo',
            'seo_description' => 'seo',
            'seo_keywords' => 'seo',
            'seo_og_image' => 'seo',
            'google_ga4_id' => 'google',
            'google_gtm_id' => 'google',
            'google_search_console' => 'google',
            'meta_pixel_id' => 'meta',
            'meta_capi_token' => 'meta',
            'meta_test_event_code' => 'meta',
        ];

        foreach ($groups as $key => $group) {
            SiteSetting::setValue($key, $validated[$key] ?? null, $group);
        }

        return back()->with('success', 'Settings, Branding & Integrations saved successfully.');
    }
}
