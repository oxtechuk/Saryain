<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\PerformanceOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeContentController extends Controller
{
    /**
     * Default Home Page CMS structure (EN & AR) matching index.html and i18n.js.
     */
    public static function defaults(): array
    {
        return [
            'hero_mode' => 'image', // image | slider | video
            'hero_video' => '',
            'hero_slider_interval' => 5,
            'hero_slides' => [],
            'hero_btn1_link' => '#services',
            'hero_btn2_link' => '#map',
            'cta_btn_link' => '/contact',
            'stats' => [
                ['value_en' => '7000+', 'value_ar' => '7000+', 'label_en' => 'Solar installations', 'label_ar' => 'تركيب طاقة شمسية'],
                ['value_en' => '500+', 'value_ar' => '500+', 'label_en' => 'Electrical projects', 'label_ar' => 'مشروع كهربائي'],
                ['value_en' => 'UAE-Wide', 'value_ar' => 'جميع الإمارات', 'label_en' => 'Project delivery', 'label_ar' => 'تنفيذ المشاريع'],
                ['value_en' => 'A2Z', 'value_ar' => 'A2Z', 'label_en' => 'End-to-end solutions', 'label_ar' => 'حلول متكاملة'],
            ],
            'texts' => [
                'hero_title' => ['en' => 'Solar & Electrical Solutions', 'ar' => 'حلول الطاقة الشمسية والكهرباء'],
                'hero_tagline' => ['en' => 'Integrated solar and electrical solutions for a more sustainable UAE.', 'ar' => 'حلول متكاملة للطاقة الشمسية والكهرباء من أجل إمارات أكثر استدامة.'],
                'hero_btn1' => ['en' => 'Our Services', 'ar' => 'خدماتنا'],
                'hero_btn2' => ['en' => 'View Projects', 'ar' => 'شاهد المشاريع'],
                'svc_eyebrow' => ['en' => 'Our Services', 'ar' => 'خدماتنا'],
                'svc_title' => ['en' => 'Complete Energy & Electrical Solutions', 'ar' => 'حلول متكاملة للطاقة والكهرباء'],
                'svc_text' => ['en' => 'From solar power to full-scale electrical works and ongoing maintenance, we deliver reliable, efficient and future-ready solutions across the UAE.', 'ar' => 'من الطاقة الشمسية إلى الأعمال الكهربائية الشاملة والصيانة المستمرة، نقدم حلولاً موثوقة وفعالة وجاهزة للمستقبل في جميع أنحاء الإمارات.'],
                'map_eyebrow' => ['en' => 'Project Map', 'ar' => 'خريطة المشاريع'],
                'map_title' => ['en' => 'Our Projects Across the UAE', 'ar' => 'مشاريعنا في أنحاء الإمارات'],
                'latest_eyebrow' => ['en' => 'Featured Projects', 'ar' => 'مشاريع مميزة'],
                'latest_title' => ['en' => 'Our Latest Projects', 'ar' => 'أحدث مشاريعنا'],
                'latest_all' => ['en' => 'View all projects', 'ar' => 'كل المشاريع'],
                'cta_title' => ['en' => "Let's Build a Sustainable Future Together", 'ar' => 'لنبنِ معاً مستقبلاً مستداماً'],
                'cta_text' => ['en' => 'Discuss your solar or electrical project with our expert team.', 'ar' => 'ناقش مشروع الطاقة الشمسية أو الكهرباء مع فريق خبرائنا.'],
                'cta_btn' => ['en' => 'Contact us today', 'ar' => 'تواصل معنا اليوم'],
                'faq_eyebrow' => ['en' => 'Common Questions', 'ar' => 'أسئلة شائعة'],
                'faq_title' => ['en' => 'Frequently Asked Questions About Solar & Electrical in the UAE', 'ar' => 'الأسئلة الشائعة حول الطاقة الشمسية والأعمال الكهربائية في الإمارات'],
            ],
            'faqs' => [
                [
                    'q_en' => 'Do you install off-grid solar systems with lithium battery storage for farms, islands, and labour camps in the UAE?',
                    'q_ar' => 'هل تقومون بتركيب منظومات طاقة شمسية مستقلة عن الشبكة (Off-Grid) مع بطاريات ليثيوم للمزارع والجزر وسكن العمال في الإمارات؟',
                    'a_en' => 'Yes. Syrian Solution designs, supplies, and commissions complete 1-phase and 3-phase off-grid solar PV plants paired with high-capacity LiFePO4 battery banks (33 kWh to 300+ kWh) across Abu Dhabi, Dubai, Sharjah, Ras Al Khaimah, Fujairah, and all UAE Emirates for 24/7 power without diesel.',
                    'a_ar' => 'نعم، نصمم ونورد ونركب محطات طاقة شمسية مستقلة (1 فاز و3 فاز) متكاملة مع بنوك بطاريات ليثيوم LiFePO4 عالية السعة لتشغيل المزارع والجزر والعزب وسكن العمال والورش على مدار 24 ساعة في أبوظبي ودبي والشارقة ورأس الخيمة والفجيرة وجميع الإمارات دون الحاجة للديزل.',
                ],
                [
                    'q_en' => 'Can solar power run deep-well submersible irrigation pumps on farms?',
                    'q_ar' => 'هل يمكن تشغيل غطاسات ومضخات آبار المزارع بالطاقة الشمسية؟',
                    'a_en' => 'Absolutely. We engineer dedicated 3-phase solar water pumping systems (from 5 HP up to 50+ HP) with MPPT solar pump inverters and optional generator hybrid integration, cutting daily diesel consumption by up to 90–100%.',
                    'a_ar' => 'بالتأكيد، ننفذ منظومات ضخ مياه زراعية بالطاقة الشمسية لتشغيل الغطاسات ومضخات الري (من 5 حصان وحتى أكثر من 50 حصان) بإنفرترات ثلاثية الطور مع إمكانية الربط الهجين مع المولد، مما يوفر 90% إلى 100% من استهلاك الديزل اليومي.',
                ],
                [
                    'q_en' => 'What is an On-Grid / Zero-Export solar system for factories, nurseries, and warehouses?',
                    'q_ar' => 'ما هو نظام الطاقة الشمسية المتصل بالشبكة (On-Grid / Zero Export) للمصانع والمستودعات والمشاتل؟',
                    'a_en' => 'An On-Grid / Zero-Export solar PV plant connects directly to your facility distribution board to offset daytime electricity bills (air conditioning, machinery, cooling) while a smart meter prevents reverse power export to the utility grid, complying with DEWA, ADDC, SEWA, and EtihadWE regulations.',
                    'a_ar' => 'هو نظام طاقة شمسية يربط مباشرة بلوحة الكهرباء الرئيسية للمصنع أو المستودع أو المشتل لتغطية الاستهلاك النهاري وتخفيض فاتورة الكهرباء بشكل كبير، مع جهاز تحكم ذكي (Zero Export) يمنع تصدير الفائض للشبكة بما يتوافق مع اشتراطات هيئات الكهرباء في الإمارات.',
                ],
                [
                    'q_en' => 'Which Emirates do you cover and how can I request a site inspection & quotation?',
                    'q_ar' => 'ما هي الإمارات التي تغطونها وكيف أطلب معاينة للموقع وعرض سعر؟',
                    'a_en' => 'We deliver turnkey solar and A2Z electrical projects across all 7 UAE Emirates (Abu Dhabi, Dubai, Sharjah, Ras Al Khaimah, Fujairah, Ajman, and Umm Al Quwain). Contact us on +971 56 799 7344 or via WhatsApp and our engineers will assess your loads and provide a tailored proposal.',
                    'a_ar' => 'ننفذ مشاريعنا في جميع إمارات الدولة السبع (أبوظبي، دبي، الشارقة، رأس الخيمة، الفجيرة، عجمان، وأم القيوين). تواصل معنا عبر الهاتف أو واتساب على الرقم +971 56 799 7344 وسيقوم فريقنا الهندسي بدراسة الأحمال ومعاينة الموقع وتقديم عرض سعر مفصل.',
                ],
            ],
        ];
    }

    /**
     * Merge stored home_cms JSON + legacy hero settings with defaults and resolve media URLs when requested.
     */
    public static function getMerged(array $settings, bool $resolveUrls = false): array
    {
        $defaults = self::defaults();
        $raw = $settings['home_cms'] ?? null;
        $stored = is_string($raw) ? (json_decode($raw, true) ?: []) : (is_array($raw) ? $raw : []);

        // Backwards compatibility with legacy hero_title / hero_subtitle settings
        if (empty($stored['texts']['hero_title']['en']) && ! empty($settings['hero_title_en'])) {
            $stored['texts']['hero_title']['en'] = $settings['hero_title_en'];
        }
        if (empty($stored['texts']['hero_title']['ar']) && ! empty($settings['hero_title_ar'])) {
            $stored['texts']['hero_title']['ar'] = $settings['hero_title_ar'];
        }
        if (empty($stored['texts']['hero_tagline']['en']) && ! empty($settings['hero_subtitle_en'])) {
            $stored['texts']['hero_tagline']['en'] = $settings['hero_subtitle_en'];
        }
        if (empty($stored['texts']['hero_tagline']['ar']) && ! empty($settings['hero_subtitle_ar'])) {
            $stored['texts']['hero_tagline']['ar'] = $settings['hero_subtitle_ar'];
        }

        $merged = array_replace_recursive($defaults, $stored);
        $merged['hero_slides'] = array_values($stored['hero_slides'] ?? []);
        if (array_key_exists('faqs', $stored) && is_array($stored['faqs'])) {
            $merged['faqs'] = array_values($stored['faqs']);
        }

        if ($resolveUrls) {
            $merged['hero_bg'] = Project::resolveMediaUrl($settings['hero_bg'] ?? null);
            $merged['cta_bg'] = Project::resolveMediaUrl($settings['cta_bg'] ?? null);
            $merged['hero_video'] = Project::resolveMediaUrl($merged['hero_video'] ?: null);
            $merged['hero_slides'] = array_values(array_filter(array_map(function (array $slide): ?array {
                $img = Project::resolveMediaUrl($slide['image'] ?? null);
                if (! $img) {
                    return null;
                }

                return [
                    'image' => $img,
                    'title' => [
                        'en' => (string) ($slide['title']['en'] ?? ''),
                        'ar' => (string) ($slide['title']['ar'] ?? ''),
                    ],
                    'tagline' => [
                        'en' => (string) ($slide['tagline']['en'] ?? ''),
                        'ar' => (string) ($slide['tagline']['ar'] ?? ''),
                    ],
                ];
            }, $merged['hero_slides'])));
        }

        return $merged;
    }

    public function index(): View
    {
        $settings = SiteSetting::getAllMap();
        $cms = self::getMerged($settings, false);

        return view('admin.content.home', compact('settings', 'cms'));
    }

    public function update(Request $request, PerformanceOptimizer $optimizer): RedirectResponse
    {
        $validated = $request->validate([
            'hero_mode' => ['required', 'in:image,slider,video'],
            'hero_bg' => ['nullable', 'string', 'max:500'],
            'hero_bg_file' => ['nullable', 'image', 'max:8192'],
            'hero_video' => ['nullable', 'string', 'max:500'],
            'hero_video_file' => ['nullable', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:102400'],
            'hero_slider_interval' => ['nullable', 'integer', 'min:2', 'max:20'],
            'existing_slides' => ['nullable', 'array'],
            'existing_slides.*.image' => ['required', 'string', 'max:500'],
            'existing_slides.*.title_en' => ['nullable', 'string', 'max:250'],
            'existing_slides.*.title_ar' => ['nullable', 'string', 'max:250'],
            'existing_slides.*.tagline_en' => ['nullable', 'string', 'max:400'],
            'existing_slides.*.tagline_ar' => ['nullable', 'string', 'max:400'],
            'new_slide_files.*' => ['nullable', 'image', 'max:8192'],
            'new_slide_url' => ['nullable', 'string', 'max:500'],
            'new_slide_title_en' => ['nullable', 'string', 'max:250'],
            'new_slide_title_ar' => ['nullable', 'string', 'max:250'],
            'new_slide_tagline_en' => ['nullable', 'string', 'max:400'],
            'new_slide_tagline_ar' => ['nullable', 'string', 'max:400'],
            'cta_bg' => ['nullable', 'string', 'max:500'],
            'cta_bg_file' => ['nullable', 'image', 'max:8192'],
            'hero_btn1_link' => ['nullable', 'string', 'max:250'],
            'hero_btn2_link' => ['nullable', 'string', 'max:250'],
            'cta_btn_link' => ['nullable', 'string', 'max:250'],
            'stats' => ['nullable', 'array'],
            'stats.*.value_en' => ['nullable', 'string', 'max:60'],
            'stats.*.value_ar' => ['nullable', 'string', 'max:60'],
            'stats.*.label_en' => ['nullable', 'string', 'max:120'],
            'stats.*.label_ar' => ['nullable', 'string', 'max:120'],
            'texts' => ['nullable', 'array'],
            'texts.*.en' => ['nullable', 'string', 'max:1000'],
            'texts.*.ar' => ['nullable', 'string', 'max:1000'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.q_en' => ['nullable', 'string', 'max:400'],
            'faqs.*.q_ar' => ['nullable', 'string', 'max:400'],
            'faqs.*.a_en' => ['nullable', 'string', 'max:2000'],
            'faqs.*.a_ar' => ['nullable', 'string', 'max:2000'],
        ]);

        // 1. Single Hero Image & CTA Background Image
        $heroBg = $validated['hero_bg'] ?? SiteSetting::getValue('hero_bg');
        if ($request->hasFile('hero_bg_file')) {
            $file = $request->file('hero_bg_file');
            $ext = strtolower($file->guessExtension() ?: 'jpg');
            $heroBg = $file->storeAs('site/hero', Str::uuid().'.'.$ext, 'public');
            $optimizer->compressImageFile(storage_path('app/public/'.$heroBg));
        }
        SiteSetting::setValue('hero_bg', $heroBg, 'branding');

        $ctaBg = $validated['cta_bg'] ?? SiteSetting::getValue('cta_bg');
        if ($request->hasFile('cta_bg_file')) {
            $file = $request->file('cta_bg_file');
            $ext = strtolower($file->guessExtension() ?: 'jpg');
            $ctaBg = $file->storeAs('site/cta', Str::uuid().'.'.$ext, 'public');
            $optimizer->compressImageFile(storage_path('app/public/'.$ctaBg));
        }
        SiteSetting::setValue('cta_bg', $ctaBg, 'branding');

        // 2. Hero Background Video
        $currentSettings = SiteSetting::getAllMap();
        $currentCms = self::getMerged($currentSettings, false);
        $heroVideo = $validated['hero_video'] ?? ($currentCms['hero_video'] ?? '');
        if ($request->hasFile('hero_video_file')) {
            $vFile = $request->file('hero_video_file');
            $ext = strtolower($vFile->guessExtension() ?: 'mp4');
            $heroVideo = $vFile->storeAs('site/hero-videos', Str::uuid().'.'.$ext, 'public');
        }

        // 3. Hero Slider Slides (existing edited + newly uploaded + optional URL slide)
        $slides = [];
        foreach (($validated['existing_slides'] ?? []) as $s) {
            if (empty($s['image'])) {
                continue;
            }
            $slides[] = [
                'image' => $s['image'],
                'title' => ['en' => (string) ($s['title_en'] ?? ''), 'ar' => (string) ($s['title_ar'] ?? '')],
                'tagline' => ['en' => (string) ($s['tagline_en'] ?? ''), 'ar' => (string) ($s['tagline_ar'] ?? '')],
            ];
        }

        if ($request->hasFile('new_slide_files')) {
            foreach ($request->file('new_slide_files') as $idx => $sFile) {
                $ext = strtolower($sFile->guessExtension() ?: 'jpg');
                $path = $sFile->storeAs('site/hero-slides', Str::uuid().'.'.$ext, 'public');
                $optimizer->compressImageFile(storage_path('app/public/'.$path));
                $slides[] = [
                    'image' => $path,
                    'title' => [
                        'en' => $idx === 0 ? (string) ($validated['new_slide_title_en'] ?? '') : '',
                        'ar' => $idx === 0 ? (string) ($validated['new_slide_title_ar'] ?? '') : '',
                    ],
                    'tagline' => [
                        'en' => $idx === 0 ? (string) ($validated['new_slide_tagline_en'] ?? '') : '',
                        'ar' => $idx === 0 ? (string) ($validated['new_slide_tagline_ar'] ?? '') : '',
                    ],
                ];
            }
        } elseif (! empty($validated['new_slide_url'])) {
            $slides[] = [
                'image' => $validated['new_slide_url'],
                'title' => [
                    'en' => (string) ($validated['new_slide_title_en'] ?? ''),
                    'ar' => (string) ($validated['new_slide_title_ar'] ?? ''),
                ],
                'tagline' => [
                    'en' => (string) ($validated['new_slide_tagline_en'] ?? ''),
                    'ar' => (string) ($validated['new_slide_tagline_ar'] ?? ''),
                ],
            ];
        }

        // 4. Stats & Texts
        $defaults = self::defaults();
        $stats = [];
        for ($i = 0; $i < 4; $i++) {
            $in = $validated['stats'][$i] ?? [];
            $def = $defaults['stats'][$i];
            $stats[] = [
                'value_en' => ($in['value_en'] ?? '') !== '' ? $in['value_en'] : $def['value_en'],
                'value_ar' => ($in['value_ar'] ?? '') !== '' ? $in['value_ar'] : ($in['value_en'] ?? $def['value_ar']),
                'label_en' => ($in['label_en'] ?? '') !== '' ? $in['label_en'] : $def['label_en'],
                'label_ar' => ($in['label_ar'] ?? '') !== '' ? $in['label_ar'] : $def['label_ar'],
            ];
        }

        $texts = [];
        foreach ($defaults['texts'] as $key => $defPair) {
            $inPair = $validated['texts'][$key] ?? [];
            $texts[$key] = [
                'en' => ($inPair['en'] ?? '') !== '' ? $inPair['en'] : $defPair['en'],
                'ar' => ($inPair['ar'] ?? '') !== '' ? $inPair['ar'] : $defPair['ar'],
            ];
        }

        $faqs = [];
        foreach (($validated['faqs'] ?? $currentCms['faqs'] ?? $defaults['faqs']) as $fq) {
            $qEn = trim((string) ($fq['q_en'] ?? ''));
            $qAr = trim((string) ($fq['q_ar'] ?? ''));
            $aEn = trim((string) ($fq['a_en'] ?? ''));
            $aAr = trim((string) ($fq['a_ar'] ?? ''));
            if ($qEn === '' && $qAr === '') {
                continue;
            }
            $faqs[] = [
                'q_en' => $qEn ?: $qAr,
                'q_ar' => $qAr ?: $qEn,
                'a_en' => $aEn ?: $aAr,
                'a_ar' => $aAr ?: $aEn,
            ];
        }

        $payload = [
            'hero_mode' => $validated['hero_mode'],
            'hero_video' => $heroVideo,
            'hero_slider_interval' => (int) ($validated['hero_slider_interval'] ?? 5),
            'hero_slides' => $slides,
            'hero_btn1_link' => ($validated['hero_btn1_link'] ?? '') ?: '#services',
            'hero_btn2_link' => ($validated['hero_btn2_link'] ?? '') ?: '#map',
            'cta_btn_link' => ($validated['cta_btn_link'] ?? '') ?: '/contact',
            'stats' => $stats,
            'texts' => $texts,
            'faqs' => $faqs,
        ];

        SiteSetting::setValue('home_cms', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'content');
        SiteSetting::setValue('hero_title_en', $texts['hero_title']['en'], 'content');
        SiteSetting::setValue('hero_title_ar', $texts['hero_title']['ar'], 'content');
        SiteSetting::setValue('hero_subtitle_en', $texts['hero_tagline']['en'], 'content');
        SiteSetting::setValue('hero_subtitle_ar', $texts['hero_tagline']['ar'], 'content');

        $optimizer->clearFrontendCache();

        return back()->with('success', 'Home page content, hero media & texts updated successfully.');
    }

    public function destroySlide(int $index, PerformanceOptimizer $optimizer): RedirectResponse
    {
        $settings = SiteSetting::getAllMap();
        $cms = self::getMerged($settings, false);
        $slides = $cms['hero_slides'] ?? [];

        if (isset($slides[$index])) {
            $path = $slides[$index]['image'] ?? '';
            if ($path && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
                Storage::disk('public')->delete($path);
            }
            array_splice($slides, $index, 1);
            $cms['hero_slides'] = array_values($slides);
            SiteSetting::setValue('home_cms', json_encode($cms, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'content');
            $optimizer->clearFrontendCache();
        }

        return back()->with('success', 'Hero slide removed.');
    }
}
