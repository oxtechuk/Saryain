<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TrafficEvent;
use App\Services\MetaConversionsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnalyticsApiController extends Controller
{
    public function track(Request $request, MetaConversionsService $metaCapi): JsonResponse
    {
        $validated = $request->validate([
            'event_type' => ['nullable', 'string', 'in:pageview,project_view,enquiry,whatsapp_click,custom'],
            'path' => ['required', 'string', 'max:500'],
            'project_id' => ['nullable', 'integer', 'exists:projects,id'],
            'project_slug' => ['nullable', 'string', 'max:200'],
            'session_id' => ['nullable', 'string', 'max:100'],
            'referrer' => ['nullable', 'string', 'max:500'],
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:120'],
            'lang' => ['nullable', 'string', 'max:10'],
        ]);

        $projectId = $validated['project_id'] ?? null;
        $slug = $validated['project_slug'] ?? null;
        if (! $slug && preg_match('#/projects/([^/?\#]+)#', $validated['path'], $m)) {
            $slug = urldecode($m[1]);
        }
        if (! $projectId && ! empty($slug)) {
            $projectId = Project::query()->where('slug', $slug)->value('id');
        }

        $ua = (string) $request->userAgent();
        $sessionId = $validated['session_id'] ?? $request->header('X-Session-Id') ?? Str::uuid()->toString();
        $visitorHash = hash('sha256', ($request->ip() ?? '0.0.0.0').'|'.$ua);

        $event = TrafficEvent::create([
            'event_type' => $validated['event_type'] ?? ($projectId ? 'project_view' : 'pageview'),
            'path' => $validated['path'],
            'project_id' => $projectId,
            'session_id' => $sessionId,
            'visitor_hash' => $visitorHash,
            'referrer' => $validated['referrer'] ?? $request->headers->get('referer'),
            'utm_source' => $validated['utm_source'] ?? null,
            'utm_medium' => $validated['utm_medium'] ?? null,
            'utm_campaign' => $validated['utm_campaign'] ?? null,
            'device_type' => $this->detectDevice($ua),
            'browser' => $this->detectBrowser($ua),
            'os' => $this->detectOs($ua),
            'lang' => $validated['lang'] ?? 'en',
            'created_at' => now(),
        ]);

        if ($event->event_type === 'whatsapp_click') {
            try {
                $metaCapi->sendEvent(
                    'Contact',
                    [
                        'ip' => $request->ip(),
                        'user_agent' => $ua,
                    ],
                    [
                        'content_name' => 'whatsapp_button',
                        'content_category' => $event->path,
                        'language' => $event->lang,
                    ],
                    $validated['referrer'] ?? $request->headers->get('referer')
                );
            } catch (\Throwable) {
                // Do not block tracking if external CAPI call fails
            }
        }

        return response()->json([
            'ok' => true,
            'event_id' => $event->id,
        ], 201);
    }

    /**
     * Unblockable server-side WhatsApp click lead recorder & 302 redirector to wa.me.
     * Works 100% reliably in Incognito / Private Browsing / AdBlock / iOS & Android webviews.
     */
    public function whatsappRedirect(Request $request, MetaConversionsService $metaCapi): RedirectResponse
    {
        $path = Str::limit((string) $request->query('p', '/'), 500, '');
        if ($path === '' || ! str_starts_with($path, '/')) {
            $refererPath = parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
            $path = is_string($refererPath) && $refererPath !== '' ? $refererPath : '/';
        }

        $lang = $request->query('lang') === 'ar' ? 'ar' : 'en';
        $slug = (string) $request->query('slug', '');
        if ($slug === '' && preg_match('#/projects/([^/?\#]+)#', $path, $m)) {
            $slug = urldecode($m[1]);
        }

        $project = $slug !== ''
            ? Project::query()->where('slug', $slug)->first(['id', 'slug', 'title'])
            : null;

        $ua = (string) $request->userAgent();
        $sessionId = Str::limit((string) ($request->query('sid') ?: Str::uuid()->toString()), 100, '');
        $visitorHash = hash('sha256', ($request->ip() ?? '0.0.0.0').'|'.$ua);
        $extRef = $request->query('ref') ?: $request->headers->get('referer');

        TrafficEvent::create([
            'event_type' => 'whatsapp_click',
            'path' => $path,
            'project_id' => $project?->id,
            'session_id' => $sessionId,
            'visitor_hash' => $visitorHash,
            'referrer' => $extRef ? Str::limit((string) $extRef, 500, '') : null,
            'utm_source' => $request->filled('src') ? Str::limit((string) $request->query('src'), 120, '') : null,
            'utm_medium' => $request->filled('med') ? Str::limit((string) $request->query('med'), 120, '') : null,
            'utm_campaign' => $request->filled('cmp') ? Str::limit((string) $request->query('cmp'), 120, '') : null,
            'device_type' => $this->detectDevice($ua),
            'browser' => $this->detectBrowser($ua),
            'os' => $this->detectOs($ua),
            'lang' => $lang,
            'created_at' => now(),
        ]);

        try {
            $metaCapi->sendEvent(
                'Contact',
                ['ip' => $request->ip(), 'user_agent' => $ua],
                ['content_name' => 'whatsapp_button', 'content_category' => $path, 'language' => $lang],
                is_string($extRef) ? $extRef : null
            );
        } catch (\Throwable) {
            // Never delay redirect if external CAPI call fails
        }

        $rawPhone = (string) (SiteSetting::getValue('whatsapp_number') ?: SiteSetting::getValue('contact_phone') ?: '+971567997344');
        $digits = preg_replace('/\D+/', '', $rawPhone) ?: '971567997344';

        $projectName = trim((string) $request->query('title', ''));
        if ($projectName === '' && $project) {
            $projectName = (string) ($project->title[$lang] ?? $project->title['en'] ?? '');
        }

        if ($projectName !== '') {
            $msg = $lang === 'ar'
                ? "مرحباً، أود الاستفسار عن مشروع: {$projectName}"
                : "Hello, I would like to enquire about project: {$projectName}";
        } else {
            $msg = $lang === 'ar'
                ? 'مرحباً، أود الاستفسار عن خدماتكم ومشاريعكم.'
                : 'Hello, I would like to enquire about your services.';
        }

        $waUrl = 'https://wa.me/'.$digits.'?text='.rawurlencode($msg);

        return redirect()->away($waUrl)->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    protected function detectDevice(string $ua): string
    {
        $lower = strtolower($ua);
        if (str_contains($lower, 'ipad') || str_contains($lower, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }

    protected function detectBrowser(string $ua): string
    {
        if (str_contains($ua, 'Edg')) {
            return 'Edge';
        }
        if (str_contains($ua, 'Chrome')) {
            return 'Chrome';
        }
        if (str_contains($ua, 'Firefox')) {
            return 'Firefox';
        }
        if (str_contains($ua, 'Safari')) {
            return 'Safari';
        }

        return 'Other';
    }

    protected function detectOs(string $ua): string
    {
        if (str_contains($ua, 'Windows')) {
            return 'Windows';
        }
        if (str_contains($ua, 'Mac OS')) {
            return 'macOS';
        }
        if (str_contains($ua, 'Android')) {
            return 'Android';
        }
        if (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            return 'iOS';
        }
        if (str_contains($ua, 'Linux')) {
            return 'Linux';
        }

        return 'Other';
    }
}
