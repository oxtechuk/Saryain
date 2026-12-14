<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Admin\HomeContentController;
use App\Http\Controllers\Controller;
use App\Models\MediaItem;
use App\Models\Project;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SiteConfigApiController extends Controller
{
    public static function buildConfigPayload(): array
    {
        return Cache::remember('sitekit.api.config', 300, function (): array {
            $settings = SiteSetting::getAllMap();
            $services = ServiceItem::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (ServiceItem $svc) => $svc->toApiArray())
                ->values()
                ->all();

            return [
                'site' => [
                    'name' => $settings['site_name'] ?? 'Syrian Solution',
                    'name_ar' => $settings['site_name_ar'] ?? ($settings['site_name'] ?? 'Syrian Solution'),
                    'brand_sub' => $settings['brand_sub'] ?? 'A2Z ELECTRICAL',
                    'tagline' => $settings['site_tagline'] ?? 'Projects & Portfolio Showcase',
                    'logo_url' => Project::resolveMediaUrl($settings['logo_url'] ?? null),
                    'logo_full_width' => ! empty($settings['logo_url']) && (($settings['logo_full_width'] ?? '1') !== '0'),
                    'hero_bg' => Project::resolveMediaUrl($settings['hero_bg'] ?? null),
                    'cta_bg' => Project::resolveMediaUrl($settings['cta_bg'] ?? null),
                    'about_image' => Project::resolveMediaUrl($settings['about_image'] ?? null),
                    'contact_email' => $settings['contact_email'] ?? 'info@syriansolution.ae',
                    'contact_phone' => $settings['contact_phone'] ?? '+971 50 123 4567',
                    'whatsapp' => $settings['whatsapp_number'] ?? null,
                    'location' => [
                        'en' => $settings['office_address_en'] ?? 'United Arab Emirates',
                        'ar' => $settings['office_address_ar'] ?? 'الإمارات العربية المتحدة',
                    ],
                    'lat' => isset($settings['office_lat']) && $settings['office_lat'] !== '' ? (float) $settings['office_lat'] : 25.2048,
                    'lng' => isset($settings['office_lng']) && $settings['office_lng'] !== '' ? (float) $settings['office_lng'] : 55.2708,
                    'default_lang' => $settings['default_lang'] ?? 'en',
                    'texts' => [
                        'hero_title' => [
                            'en' => $settings['hero_title_en'] ?? null,
                            'ar' => $settings['hero_title_ar'] ?? null,
                        ],
                        'hero_subtitle' => [
                            'en' => $settings['hero_subtitle_en'] ?? null,
                            'ar' => $settings['hero_subtitle_ar'] ?? null,
                        ],
                        'about_title' => [
                            'en' => $settings['about_title_en'] ?? null,
                            'ar' => $settings['about_title_ar'] ?? null,
                        ],
                        'about_text' => [
                            'en' => $settings['about_text_en'] ?? null,
                            'ar' => $settings['about_text_ar'] ?? null,
                        ],
                    ],
                ],
                'services' => $services,
                'home' => HomeContentController::getMerged($settings, true),
                'integrations' => [
                    'google' => [
                        'ga4_measurement_id' => $settings['google_ga4_id'] ?? null,
                        'gtm_container_id' => $settings['google_gtm_id'] ?? null,
                        'search_console_meta' => $settings['google_search_console'] ?? null,
                    ],
                    'meta' => [
                        'pixel_id' => $settings['meta_pixel_id'] ?? null,
                        'capi_enabled' => ! empty($settings['meta_pixel_id']) && ! empty($settings['meta_capi_token']),
                    ],
                ],
            ];
        });
    }

    public function config(): JsonResponse
    {
        return response()
            ->json(['data' => self::buildConfigPayload()])
            ->header('Cache-Control', 'public, max-age=120');
    }

    public function media(Request $request): JsonResponse
    {
        $query = MediaItem::query()->latest();

        if ($request->filled('type') && in_array($request->type, ['image', 'video'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', (int) $request->project_id);
        }

        $items = $query->get()->map(fn (MediaItem $item) => [
            'id' => $item->id,
            'title' => $item->title,
            'type' => $item->type,
            'url' => $item->url,
            'mime_type' => $item->mime_type,
            'size_bytes' => $item->size_bytes,
            'project_id' => $item->project_id,
            'created_at' => $item->created_at?->toIso8601String(),
        ]);

        return response()->json(['data' => $items]);
    }
}
