<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\SiteConfigApiController;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class FrontendController extends Controller
{
    public function projectDetail(Request $request, string $idOrSlug): Response
    {
        return $this->page($request, 'project', $idOrSlug);
    }

    public function page(Request $request, string $page = 'index', ?string $idOrSlugParam = null): Response
    {
        $allowed = ['index', 'projects', 'project', 'about', 'contact'];
        if (! in_array($page, $allowed, true)) {
            abort(404);
        }

        $file = resource_path("front/{$page}.html");
        if (! File::exists($file)) {
            abort(404);
        }

        $html = File::get($file);

        try {
            $settings = SiteSetting::getAllMap();
        } catch (\Throwable) {
            $settings = [];
        }

        $siteName = $settings['site_name'] ?? 'Syrian Solution';
        $seoTitle = $settings['seo_title'] ?? null;
        $seoDesc = $settings['seo_description'] ?? ($settings['site_tagline'] ?? 'Projects & Portfolio Showcase');
        $seoKeywords = $settings['seo_keywords'] ?? null;
        $seoOgImage = Project::resolveMediaUrl($settings['seo_og_image'] ?? null)
            ?: Project::resolveMediaUrl($settings['hero_bg'] ?? null);
        $favicon = Project::resolveMediaUrl($settings['favicon_url'] ?? null);

        $pageLabels = [
            'index' => $seoTitle ?: $siteName,
            'projects' => 'Projects — '.$siteName,
            'about' => 'About Us — '.$siteName,
            'contact' => 'Contact Us — '.$siteName,
            'project' => 'Project Details — '.$siteName,
        ];

        $finalTitle = $pageLabels[$page] ?? $siteName;
        $finalDesc = $seoDesc;
        $finalImage = $seoOgImage;
        $canonicalUrl = $request->fullUrl();
        $jsonLd = null;

        // Server-side SEO for individual project pages (/projects/{slug} or /project?id=...)
        $idOrSlug = $idOrSlugParam ?: ($request->filled('id') ? $request->string('id')->toString() : null);
        if ($page === 'project' && $idOrSlug) {
            try {
                $project = Project::query()
                    ->where('is_published', true)
                    ->where(function ($q) use ($idOrSlug) {
                        if (is_numeric($idOrSlug)) {
                            $q->where('id', (int) $idOrSlug)->orWhere('slug', $idOrSlug);
                        } else {
                            $q->where('slug', $idOrSlug);
                        }
                    })
                    ->first();

                if ($project) {
                    $pTitle = $project->title['en'] ?? $project->slug;
                    $finalTitle = "{$pTitle} — {$siteName}";
                    $finalDesc = $project->summary['en'] ?? $finalDesc;
                    if ($project->cover_url) {
                        $finalImage = $project->cover_url;
                    }
                    $jsonLd = [
                        '@context' => 'https://schema.org',
                        '@type' => 'CreativeWork',
                        'name' => $pTitle,
                        'description' => $finalDesc,
                        'url' => $canonicalUrl,
                        'image' => $finalImage,
                        'locationCreated' => $project->city['en'] ?? null,
                    ];
                }
            } catch (\Throwable) {
                // ignore DB errors during early boot
            }
        } elseif ($page === 'index') {
            $jsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => url('/'),
                'logo' => Project::resolveMediaUrl($settings['logo_url'] ?? null) ?: asset('assets/img/logo.svg'),
                'email' => $settings['contact_email'] ?? null,
                'telephone' => $settings['contact_phone'] ?? null,
            ];
        }

        $escapedTitle = e($finalTitle);
        $html = preg_replace('/<title>.*?<\/title>/is', "<title>{$escapedTitle}</title>", $html, 1);

        $headInject = "\n  <meta name=\"robots\" content=\"index, follow\">";
        $gscToken = trim((string) ($settings['google_search_console'] ?? 'P7b1iwzbt0vQl4MdX5QCTVojQp7wi7x6bTgnurq7h14'));
        if ($gscToken !== '') {
            if (preg_match('/content=["\']([^"\']+)["\']/i', $gscToken, $m)) {
                $gscToken = $m[1];
            }
            $headInject .= "\n  <meta name=\"google-site-verification\" content=\"".e($gscToken).'">';
        }
        $headInject .= "\n  <link rel=\"author\" href=\"https://oxtech.uk/\">";
        $headInject .= "\n  <link rel=\"canonical\" href=\"".e($canonicalUrl).'">';
        if ($favicon) {
            $headInject .= "\n  <link rel=\"icon\" href=\"".e($favicon).'">';
        }
        if ($finalDesc) {
            $headInject .= "\n  <meta name=\"description\" content=\"".e($finalDesc).'">';
            $headInject .= "\n  <meta property=\"og:description\" content=\"".e($finalDesc).'">';
            $headInject .= "\n  <meta name=\"twitter:description\" content=\"".e($finalDesc).'">';
        }
        if ($seoKeywords) {
            $headInject .= "\n  <meta name=\"keywords\" content=\"".e($seoKeywords).'">';
        }
        $headInject .= "\n  <meta property=\"og:type\" content=\"".($page === 'project' ? 'article' : 'website').'">';
        $headInject .= "\n  <meta property=\"og:site_name\" content=\"".e($siteName).'">';
        $headInject .= "\n  <meta property=\"og:url\" content=\"".e($canonicalUrl).'">';
        $headInject .= "\n  <meta property=\"og:title\" content=\"{$escapedTitle}\">";
        $headInject .= "\n  <meta name=\"twitter:card\" content=\"summary_large_image\">";
        $headInject .= "\n  <meta name=\"twitter:title\" content=\"{$escapedTitle}\">";
        if ($finalImage) {
            $headInject .= "\n  <meta property=\"og:image\" content=\"".e($finalImage).'">';
            $headInject .= "\n  <meta name=\"twitter:image\" content=\"".e($finalImage).'">';
        }
        if ($jsonLd) {
            $headInject .= "\n  <script type=\"application/ld+json\">".json_encode(array_filter($jsonLd), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).'</script>';
        }

        // Preload above-the-fold hero image on home page for faster LCP
        if ($page === 'index' && ! empty($settings['hero_bg'])) {
            $heroPreload = Project::resolveMediaUrl($settings['hero_bg']);
            if ($heroPreload) {
                $headInject .= "\n  <link rel=\"preload\" as=\"image\" href=\"".e($heroPreload).'" fetchpriority="high">';
            }
        }

        // Inline cached site config & published projects to eliminate sequential API waterfall on first paint
        try {
            $initialConfig = SiteConfigApiController::buildConfigPayload();
            $headInject .= "\n  <script>window.__INITIAL_CONFIG__=".json_encode($initialConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).';';
            if (in_array($page, ['index', 'projects', 'project'], true)) {
                $initialProjects = ProjectApiController::allPublishedPayload();
                $headInject .= 'window.__INITIAL_PROJECTS__='.json_encode($initialProjects, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).';';
            }
            $headInject .= '</script>';
        } catch (\Throwable) {
            // Fallback to runtime /api fetch if DB is unavailable
        }

        // Cache-bust minified CSS & JS assets using current assets_version
        $assetVer = rawurlencode((string) ($settings['assets_version'] ?? '1'));
        $html = preg_replace('/(assets\/(?:css|js)\/[a-zA-Z0-9._-]+\.(?:css|js))(?=["\'])/', '$1?v='.$assetVer, $html) ?? $html;

        $html = preg_replace('/<head([^>]*)>/i', "<head$1>\n  <base href=\"/\">", $html, 1);
        $html = str_ireplace('</head>', $headInject."\n</head>", $html);

        return response($html, 200)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=60');
    }
}
