<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\HomeContentController;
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

        $lang = $request->query('lang') === 'ar' ? 'ar' : 'en';
        $isAr = $lang === 'ar';

        $siteNameEn = $settings['site_name'] ?? 'Syrian Solution';
        $siteNameAr = $settings['site_name_ar'] ?? 'السورية للحلول الكهربائية';
        $siteName = $isAr ? $siteNameAr : $siteNameEn;

        $seoTitleEn = $settings['seo_title'] ?? null;
        $seoDescEn = $settings['seo_description'] ?? ($settings['site_tagline'] ?? 'Integrated solar PV, lithium battery storage, solar water pumping, and A2Z electrical contracting across the UAE.');
        $seoDescAr = 'تصميم وتوريد وتركيب محطات الطاقة الشمسية المستقلة والمتصلة بالشبكة، تخزين بطاريات الليثيوم، تشغيل غطاسات ومضخات المزارع، والمقاولات الكهربائية في جميع إمارات الدولة.';
        $seoKeywords = $settings['seo_keywords'] ?? 'solar energy UAE, off-grid solar Abu Dhabi, solar water pump RAK, electrical contracting UAE, شركة طاقة شمسية الإمارات, تركيب ألواح شمسية أبوظبي ودبي والشارقة ورأس الخيمة';

        $seoOgImage = Project::resolveMediaUrl($settings['seo_og_image'] ?? null)
            ?: Project::resolveMediaUrl($settings['hero_bg'] ?? null);
        $favicon = Project::resolveMediaUrl($settings['favicon_url'] ?? null);
        $logoUrl = Project::resolveMediaUrl($settings['logo_url'] ?? null) ?: asset('assets/img/logo.svg');

        $homeCms = HomeContentController::getMerged($settings, true);

        $pageLabels = $isAr ? [
            'index' => "{$siteNameAr} — حلول الطاقة الشمسية والمقاولات الكهربائية في الإمارات",
            'projects' => "مشاريع الطاقة الشمسية والكهرباء في الإمارات — {$siteNameAr}",
            'about' => "من نحن — {$siteNameAr} A2Z Electrical",
            'contact' => "تواصل معنا — {$siteNameAr}",
            'project' => "تفاصيل المشروع — {$siteNameAr}",
        ] : [
            'index' => $seoTitleEn ?: "{$siteNameEn} — Solar & Electrical Engineering UAE",
            'projects' => "Solar & Electrical Projects Across the UAE — {$siteNameEn}",
            'about' => "About Us — {$siteNameEn} A2Z Electrical",
            'contact' => "Contact Us — {$siteNameEn}",
            'project' => "Project Details — {$siteNameEn}",
        ];

        $finalTitle = $pageLabels[$page] ?? $siteName;
        $finalDesc = $isAr ? $seoDescAr : $seoDescEn;
        $finalImage = $seoOgImage;

        $baseCleanUrl = $request->url();
        $enAltUrl = $baseCleanUrl;
        $arAltUrl = $baseCleanUrl.'?lang=ar';
        $canonicalUrl = $isAr ? $arAltUrl : $enAltUrl;

        $initialConfig = null;
        $initialProjects = [];
        try {
            $initialConfig = SiteConfigApiController::buildConfigPayload();
            if (in_array($page, ['index', 'projects', 'project'], true)) {
                $initialProjects = ProjectApiController::allPublishedPayload();
            }
        } catch (\Throwable) {
            // Fallback gracefully if DB is unavailable
        }

        $jsonLdGraph = [];

        // Server-side SEO + SSR content for individual project pages (/projects/{slug})
        $idOrSlug = $idOrSlugParam ?: ($request->filled('id') ? $request->string('id')->toString() : null);
        $currentProject = null;
        if ($page === 'project' && $idOrSlug) {
            try {
                $currentProject = Project::query()
                    ->where('is_published', true)
                    ->where(function ($q) use ($idOrSlug): void {
                        if (is_numeric($idOrSlug)) {
                            $q->where('id', (int) $idOrSlug)->orWhere('slug', $idOrSlug);
                        } else {
                            $q->where('slug', $idOrSlug);
                        }
                    })
                    ->first();
            } catch (\Throwable) {
                $currentProject = null;
            }
        }

        if ($currentProject) {
            $pTitle = $this->pickLang($currentProject->title, $lang) ?: $currentProject->slug;
            $pCity = $this->pickLang($currentProject->city, $lang);
            $pSummary = $this->pickLang($currentProject->summary, $lang);
            $pDesc = $this->pickLang($currentProject->description, $lang);

            $titleParts = array_filter([$pTitle, $pCity, $siteName]);
            $finalTitle = implode(' — ', $titleParts);
            $finalDesc = $pSummary ?: ($pDesc ?: $finalDesc);
            if ($currentProject->cover_url) {
                $finalImage = $currentProject->cover_url;
            }

            $projectUrl = url('/projects/'.$currentProject->slug);
            $enAltUrl = $projectUrl;
            $arAltUrl = $projectUrl.'?lang=ar';
            $canonicalUrl = $isAr ? $arAltUrl : $enAltUrl;

            $jsonLdGraph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $isAr ? 'الرئيسية' : 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $isAr ? 'المشاريع' : 'Projects', 'item' => url('/projects')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $pTitle, 'item' => $canonicalUrl],
                ],
            ];

            $images = array_values(array_unique(array_filter(array_merge(
                [$currentProject->cover_url],
                $currentProject->gallery_urls
            ))));

            $place = array_filter([
                '@type' => 'Place',
                'name' => $pCity ?: 'United Arab Emirates',
                'geo' => ($currentProject->lat && $currentProject->lng) ? [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $currentProject->lat,
                    'longitude' => $currentProject->lng,
                ] : null,
            ]);

            $jsonLdGraph[] = array_filter([
                '@type' => 'CreativeWork',
                'name' => $pTitle,
                'description' => $finalDesc,
                'url' => $canonicalUrl,
                'inLanguage' => $lang,
                'image' => $images ?: ($finalImage ? [$finalImage] : null),
                'dateCreated' => $currentProject->year ? (string) $currentProject->year : null,
                'locationCreated' => $place,
                'creator' => [
                    '@type' => 'Organization',
                    'name' => $siteNameEn,
                    'url' => url('/'),
                ],
            ]);

            foreach ($currentProject->video_urls as $vid) {
                $jsonLdGraph[] = array_filter([
                    '@type' => 'VideoObject',
                    'name' => $vid['title'] ?: $pTitle,
                    'description' => $finalDesc,
                    'thumbnailUrl' => $finalImage ? [$finalImage] : null,
                    'contentUrl' => $vid['url'],
                    'uploadDate' => ($currentProject->created_at ?? now())->toAtomString(),
                ]);
            }

            // Pre-render semantic project HTML inside #projectRoot so Google indexes full specs & images without waiting for JS
            $ssrProjectHtml = $this->buildProjectSsrHtml($currentProject, $lang);
            $html = str_replace('<div id="projectRoot"></div>', '<div id="projectRoot">'.$ssrProjectHtml.'</div>', $html);
            $html = preg_replace('/(<span[^>]*id="crumbCurrent"[^>]*>).*?(<\/span>)/s', '$1'.e($pTitle).'$2', $html, 1) ?? $html;
        } elseif ($page === 'index') {
            $servicesCatalog = collect($initialConfig['services'] ?? [])->map(fn (array $s) => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $this->pickLang($s['title'] ?? null, $lang),
                    'description' => $this->pickLang($s['description'] ?? null, $lang),
                ],
            ])->values()->all();

            $jsonLdGraph[] = array_filter([
                '@type' => 'ElectricalContractor',
                '@id' => url('/').'#organization',
                'name' => $siteNameEn,
                'alternateName' => $siteNameAr,
                'description' => $finalDesc,
                'url' => url('/'),
                'logo' => $logoUrl,
                'image' => $finalImage ?: $logoUrl,
                'email' => $settings['contact_email'] ?? null,
                'telephone' => $settings['contact_phone'] ?? null,
                'priceRange' => '$$',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => $settings['office_address_en'] ?? 'United Arab Emirates',
                    'addressCountry' => 'AE',
                ],
                'geo' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => (float) ($settings['office_lat'] ?? 25.2048),
                    'longitude' => (float) ($settings['office_lng'] ?? 55.2708),
                ],
                'areaServed' => [
                    ['@type' => 'AdministrativeArea', 'name' => 'Abu Dhabi'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Dubai'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Sharjah'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Ras Al Khaimah'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Fujairah'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Ajman'],
                    ['@type' => 'AdministrativeArea', 'name' => 'Umm Al Quwain'],
                ],
                'hasOfferCatalog' => $servicesCatalog ? [
                    '@type' => 'OfferCatalog',
                    'name' => $isAr ? 'خدمات الطاقة الشمسية والكهرباء' : 'Solar & Electrical Services',
                    'itemListElement' => $servicesCatalog,
                ] : null,
            ]);

            $faqEntities = [];
            foreach (($homeCms['faqs'] ?? []) as $fq) {
                $q = $isAr ? ($fq['q_ar'] ?? $fq['q_en'] ?? '') : ($fq['q_en'] ?? $fq['q_ar'] ?? '');
                $a = $isAr ? ($fq['a_ar'] ?? $fq['a_en'] ?? '') : ($fq['a_en'] ?? $fq['a_ar'] ?? '');
                if ($q !== '' && $a !== '') {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $q,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $a,
                        ],
                    ];
                }
            }
            if ($faqEntities) {
                $jsonLdGraph[] = [
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ];
            }

            // Pre-render Hero H1, tagline, featured projects internal links & FAQ items in server HTML
            $heroTitle = $this->pickLang($homeCms['texts']['hero_title'] ?? null, $lang);
            $heroTag = $this->pickLang($homeCms['texts']['hero_tagline'] ?? null, $lang);
            $html = str_replace('data-i18n="hero.title"></h1>', 'data-i18n="hero.title">'.e($heroTitle).'</h1>', $html);
            $html = str_replace('data-i18n="hero.tagline"></p>', 'data-i18n="hero.tagline">'.e($heroTag).'</p>', $html);

            if ($initialProjects) {
                $featured = array_slice(array_values(array_filter($initialProjects, fn ($p) => ! empty($p['featured']))) ?: $initialProjects, 0, 6);
                $cardsHtml = $this->buildProjectCardsSsr($featured, $lang);
                $html = str_replace('id="latestGrid"></div>', 'id="latestGrid">'.$cardsHtml.'</div>', $html);
            }

            $faqSsr = $this->buildFaqSsrHtml($homeCms['faqs'] ?? [], $lang);
            $html = str_replace('id="homeFaqList"></div>', 'id="homeFaqList">'.$faqSsr.'</div>', $html);
        } elseif ($page === 'projects' && $initialProjects) {
            $cardsHtml = $this->buildProjectCardsSsr($initialProjects, $lang);
            $html = str_replace('id="projectsGrid"></div>', 'id="projectsGrid">'.$cardsHtml.'</div>', $html);
        }

        // Set <html lang="..." dir="..."> server-side
        if ($isAr) {
            $html = preg_replace('/<html[^>]*>/i', '<html lang="ar" dir="rtl">', $html, 1) ?? $html;
        }

        $escapedTitle = e($finalTitle);
        $html = preg_replace('/<title>.*?<\/title>/is', "<title>{$escapedTitle}</title>", $html, 1) ?? $html;
        // Strip static meta description in index.html so we never emit duplicate meta description tags
        $html = preg_replace('/\s*<meta\s+name=["\']description["\'][^>]*>/i', '', $html) ?? $html;

        $headInject = "\n  <meta name=\"robots\" content=\"index, follow, max-image-preview:large\">";
        $gscToken = trim((string) ($settings['google_search_console'] ?? 'P7b1iwzbt0vQl4MdX5QCTVojQp7wi7x6bTgnurq7h14'));
        if ($gscToken !== '') {
            if (preg_match('/content=["\']([^"\']+)["\']/i', $gscToken, $m)) {
                $gscToken = $m[1];
            }
            $headInject .= "\n  <meta name=\"google-site-verification\" content=\"".e($gscToken).'">';
        }
        $headInject .= "\n  <link rel=\"author\" href=\"https://oxtech.uk/\">";
        $headInject .= "\n  <link rel=\"canonical\" href=\"".e($canonicalUrl).'">';
        $headInject .= "\n  <link rel=\"alternate\" hreflang=\"en\" href=\"".e($enAltUrl).'">';
        $headInject .= "\n  <link rel=\"alternate\" hreflang=\"ar\" href=\"".e($arAltUrl).'">';
        $headInject .= "\n  <link rel=\"alternate\" hreflang=\"x-default\" href=\"".e($enAltUrl).'">';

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
        $headInject .= "\n  <meta property=\"og:locale\" content=\"".($isAr ? 'ar_AE' : 'en_AE').'">';
        $headInject .= "\n  <meta property=\"og:locale:alternate\" content=\"".($isAr ? 'en_AE' : 'ar_AE').'">';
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
        if ($jsonLdGraph) {
            $jsonLdPayload = [
                '@context' => 'https://schema.org',
                '@graph' => $jsonLdGraph,
            ];
            $headInject .= "\n  <script type=\"application/ld+json\">".json_encode($jsonLdPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).'</script>';
        }

        if ($page === 'index' && ! empty($settings['hero_bg'])) {
            $heroPreload = Project::resolveMediaUrl($settings['hero_bg']);
            if ($heroPreload) {
                $headInject .= "\n  <link rel=\"preload\" as=\"image\" href=\"".e($heroPreload).'" fetchpriority="high">';
            }
        }

        if ($initialConfig !== null) {
            $headInject .= "\n  <script>window.__INITIAL_CONFIG__=".json_encode($initialConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).';';
            if (in_array($page, ['index', 'projects', 'project'], true)) {
                $headInject .= 'window.__INITIAL_PROJECTS__='.json_encode($initialProjects, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).';';
            }
            $headInject .= '</script>';
        }

        $mtime = max(
            (int) @filemtime(public_path('assets/css/style.css')),
            (int) @filemtime(public_path('assets/js/layout.js')),
            (int) @filemtime(public_path('assets/js/pages.js')),
            (int) @filemtime(public_path('assets/js/data.js')),
            1
        );
        $assetVer = rawurlencode(((string) ($settings['assets_version'] ?? '')).'-'.$mtime);
        $html = preg_replace('/(assets\/(?:css|js)\/[a-zA-Z0-9._-]+\.(?:css|js))(?=["\'])/', '$1?v='.$assetVer, $html) ?? $html;

        $html = preg_replace('/<head([^>]*)>/i', "<head$1>\n  <base href=\"/\">", $html, 1) ?? $html;
        $html = str_ireplace('</head>', $headInject."\n</head>", $html);

        return response($html, 200)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    protected function pickLang(mixed $val, string $lang): string
    {
        if (is_string($val) || is_numeric($val)) {
            return (string) $val;
        }
        if (is_array($val)) {
            return (string) ($val[$lang] ?? $val['en'] ?? $val['ar'] ?? '');
        }

        return '';
    }

    protected function buildProjectCardsSsr(array $projects, string $lang): string
    {
        $suffix = $lang === 'ar' ? '?lang=ar' : '';
        $out = '';
        foreach ($projects as $p) {
            $title = e($this->pickLang($p['title'] ?? null, $lang));
            $city = e($this->pickLang($p['city'] ?? null, $lang));
            $slug = rawurlencode((string) ($p['slug'] ?? $p['id'] ?? ''));
            $cover = e((string) ($p['cover'] ?? 'assets/img/placeholder.svg'));
            $out .= '<a class="card project-card" href="/projects/'.$slug.$suffix.'">'
                .'<div class="thumb"><img src="'.$cover.'" alt="'.$title.' — '.$city.'" loading="lazy" decoding="async"></div>'
                .'<div class="meta"><div><h3>'.$title.'</h3><div class="loc">'.$city.'</div></div></div>'
                .'</a>';
        }

        return $out;
    }

    protected function buildProjectSsrHtml(Project $p, string $lang): string
    {
        $title = e($this->pickLang($p->title, $lang));
        $summary = e($this->pickLang($p->summary, $lang));
        $desc = e($this->pickLang($p->description, $lang));
        $city = e($this->pickLang($p->city, $lang));
        $type = e($this->pickLang($p->type, $lang));
        $system = e($this->pickLang($p->system, $lang));
        $solution = e($this->pickLang($p->solution, $lang));
        $scope = e($this->pickLang($p->scope, $lang));
        $standards = e($this->pickLang($p->standards, $lang));
        $capacity = e((string) ($p->capacity ?? ''));

        $imgsHtml = '';
        foreach (array_slice($p->gallery_urls ?: array_filter([$p->cover_url]), 0, 6) as $idx => $imgUrl) {
            $imgsHtml .= '<img src="'.e($imgUrl).'" alt="'.$title.' — '.$city.' ('.($idx + 1).')" loading="lazy" decoding="async">';
        }

        return '<article class="ssr-project">'
            .'<h1>'.$title.'</h1>'
            .'<p>'.$summary.'</p>'
            .'<p>'.$desc.'</p>'
            .'<ul>'
            .($city !== '' ? '<li>'.$city.'</li>' : '')
            .($capacity !== '' ? '<li>'.$capacity.'</li>' : '')
            .($type !== '' ? '<li>'.$type.'</li>' : '')
            .($system !== '' ? '<li>'.$system.'</li>' : '')
            .($solution !== '' ? '<li>'.$solution.'</li>' : '')
            .($scope !== '' ? '<li>'.$scope.'</li>' : '')
            .($standards !== '' ? '<li>'.$standards.'</li>' : '')
            .'</ul>'
            .'<div>'.$imgsHtml.'</div>'
            .'</article>';
    }

    protected function buildFaqSsrHtml(array $faqs, string $lang): string
    {
        $isAr = $lang === 'ar';
        $out = '';
        foreach ($faqs as $idx => $fq) {
            $q = e((string) ($isAr ? ($fq['q_ar'] ?? $fq['q_en'] ?? '') : ($fq['q_en'] ?? $fq['q_ar'] ?? '')));
            $a = e((string) ($isAr ? ($fq['a_ar'] ?? $fq['a_en'] ?? '') : ($fq['a_en'] ?? $fq['a_ar'] ?? '')));
            if ($q === '' || $a === '') {
                continue;
            }
            $open = $idx === 0 ? ' open' : '';
            $out .= '<details class="card faq-item"'.$open.'><summary><span>'.$q.'</span><span class="faq-plus">+</span></summary><div class="faq-ans"><p>'.$a.'</p></div></details>';
        }

        return $out;
    }
}
