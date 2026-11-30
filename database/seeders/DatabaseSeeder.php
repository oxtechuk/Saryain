<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ServiceItem;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        User::query()->updateOrCreate(
            ['email' => 'admin@sitekit.local'],
            [
                'name' => 'SiteKit Admin',
                'password' => Hash::make('password'),
            ]
        );

        $u = fn (string $id, int $w = 1400) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=80";

        $img = [
            'solar1' => $u('1509391366360-2e959784a276'),
            'solar2' => $u('1508514177221-188b1cf16e9d'),
            'solar3' => $u('1497440001374-f26997328c1b'),
            'solar4' => $u('1559302504-64aae6ca6b6d'),
            'solar5' => $u('1613665813446-82a78c468a1d'),
            'elec1' => $u('1621905251189-08b45d6a269e'),
            'elec2' => $u('1473341304170-971dccb5ac1e'),
            'elec3' => $u('1581092160562-40aa08e78837'),
            'elec4' => $u('1581094794329-c8112a89af12'),
            'dubai' => $u('1512453979798-5ea266f8880c', 2000),
        ];

        // 2. Site Branding, Contact, Images & SEO
        $settings = [
            ['site_name', 'Syrian Solution', 'general'],
            ['site_name_ar', 'السورية للحلول الكهربائية', 'general'],
            ['brand_sub', 'A2Z ELECTRICAL', 'general'],
            ['contact_phone', '+971 50 123 4567', 'general'],
            ['whatsapp_number', '+971501234567', 'general'],
            ['contact_email', 'info@syriansolution.ae', 'general'],
            ['office_address_en', 'United Arab Emirates', 'general'],
            ['office_address_ar', 'الإمارات العربية المتحدة', 'general'],
            ['office_lat', '25.2048', 'general'],
            ['office_lng', '55.2708', 'general'],
            ['default_lang', 'en', 'general'],
            ['hero_bg', $img['dubai'], 'branding'],
            ['cta_bg', $img['solar1'], 'branding'],
            ['about_image', $img['solar3'], 'branding'],
            ['seo_title', 'Syrian Solution — Solar & Electrical Engineering UAE', 'seo'],
            ['seo_description', 'Integrated solar PV and electrical contracting solutions across the UAE.', 'seo'],
            ['seo_keywords', 'solar energy UAE, electrical contracting Dubai, PV installation, O&M maintenance', 'seo'],
        ];

        foreach ($settings as [$key, $value, $group]) {
            SiteSetting::setValue($key, $value, $group);
        }

        // 3. Services
        $services = [
            [
                'slug' => 'solar',
                'icon' => 'sun',
                'title' => ['en' => 'Solar Solutions', 'ar' => 'حلول الطاقة الشمسية'],
                'description' => ['en' => 'Design, supply and installation of high-performance solar systems for residential, commercial and industrial needs.', 'ar' => 'تصميم وتوريد وتركيب أنظمة طاقة شمسية عالية الأداء للمباني السكنية والتجارية والصناعية.'],
                'image' => $img['solar2'],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'electrical',
                'icon' => 'bolt',
                'title' => ['en' => 'Electrical Works', 'ar' => 'الأعمال الكهربائية'],
                'description' => ['en' => 'Complete electrical solutions including installation, distribution, upgrade and integration to the highest standards.', 'ar' => 'حلول كهربائية متكاملة تشمل التمديدات ولوحات التوزيع والتحديث والربط وفق أعلى المعايير.'],
                'image' => $img['elec1'],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'maintenance',
                'icon' => 'tools',
                'title' => ['en' => 'Maintenance', 'ar' => 'الصيانة والتشغيل'],
                'description' => ['en' => 'Proactive and reliable maintenance services to ensure optimal performance, safety and long-term efficiency.', 'ar' => 'خدمات صيانة وقائية وموثوقة لضمان أفضل أداء وسلامة وكفاءة على المدى الطويل.'],
                'image' => $img['elec3'],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $svc) {
            ServiceItem::query()->updateOrCreate(['slug' => $svc['slug']], $svc);
        }

        // 4. Portfolio Projects
        $projects = [
            [
                'slug' => 'commercial-solar-business-bay',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 1,
                'title' => ['en' => 'Commercial Solar Project', 'ar' => 'مشروع طاقة شمسية تجاري'],
                'summary' => ['en' => 'A commercial rooftop solar project delivering a reliable and sustainable power solution for business operations.', 'ar' => 'مشروع طاقة شمسية تجاري على السطح يوفر حلاً موثوقاً ومستداماً للطاقة لعمليات الأعمال.'],
                'description' => ['en' => 'Complete design, equipment supply, installation, testing and commissioning of a 450 kWp rooftop PV system in Business Bay.', 'ar' => 'تصميم وتوريد وتركيب واختبار وتشغيل نظام طاقة شمسية بقدرة 450 كيلوواط في الخليج التجاري.'],
                'type' => ['en' => 'Rooftop Solar', 'ar' => 'طاقة شمسية على السطح'],
                'city' => ['en' => 'Business Bay, Dubai', 'ar' => 'الخليج التجاري، دبي'],
                'emirate' => 'dubai',
                'lat' => 25.1850,
                'lng' => 55.2650,
                'capacity' => '450 kWp',
                'scope' => ['en' => 'Design, supply & installation', 'ar' => 'تصميم وتوريد وتركيب'],
                'system' => ['en' => 'Grid-tied rooftop PV', 'ar' => 'نظام كهروضوئي متصل بالشبكة'],
                'solution' => ['en' => 'Solar & electrical works', 'ar' => 'أعمال الطاقة الشمسية والكهرباء'],
                'standards' => ['en' => 'DEWA Shams Dubai & IEC', 'ar' => 'معايير شمس دبي و IEC'],
                'cover' => $img['solar1'],
                'gallery' => [$img['solar1'], $img['elec1'], $img['elec4'], $img['solar3'], $img['solar4']],
            ],
            [
                'slug' => 'residential-solar-dubai-marina',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 2,
                'title' => ['en' => 'Residential Solar Installation', 'ar' => 'تركيب طاقة شمسية سكني'],
                'summary' => ['en' => 'A premium villa rooftop system cutting grid consumption while blending with the architecture.', 'ar' => 'نظام شمسي فاخر لسطح فيلا يقلل استهلاك الشبكة ويتناغم مع التصميم المعماري.'],
                'description' => ['en' => 'Turn-key residential PV system including load study, DEWA net-metering, mounting, inverter setup and smart monitoring.', 'ar' => 'نظام كهروضوئي سكني متكامل يشمل دراسة الأحمال والعداد الصافي والتثبيت والمراقبة الذكية.'],
                'type' => ['en' => 'Villa Rooftop Solar', 'ar' => 'طاقة شمسية لسطح فيلا'],
                'city' => ['en' => 'Dubai Marina, Dubai', 'ar' => 'دبي مارينا، دبي'],
                'emirate' => 'dubai',
                'lat' => 25.0805,
                'lng' => 55.1403,
                'capacity' => '25 kWp',
                'scope' => ['en' => 'Turn-key installation', 'ar' => 'تركيب متكامل'],
                'system' => ['en' => 'On-grid PV', 'ar' => 'نظام متصل بالشبكة'],
                'solution' => ['en' => 'Solar & net-metering', 'ar' => 'طاقة شمسية وعداد صافي'],
                'standards' => ['en' => 'DEWA Shams Dubai', 'ar' => 'شمس دبي'],
                'cover' => $img['solar5'],
                'gallery' => [$img['solar5'], $img['solar2'], $img['elec1'], $img['solar4']],
            ],
            [
                'slug' => 'industrial-electrical-mussafah',
                'category' => 'electrical',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2025,
                'sort_order' => 3,
                'title' => ['en' => 'Industrial Electrical Upgrade', 'ar' => 'تحديث كهربائي صناعي'],
                'summary' => ['en' => 'Full LV distribution upgrade for a manufacturing facility with zero production downtime.', 'ar' => 'تحديث كامل لشبكة توزيع الجهد المنخفض لمنشأة تصنيع دون توقف للإنتاج.'],
                'description' => ['en' => 'Replacement of main distribution boards, cable trays and power factor correction executed in phases.', 'ar' => 'استبدال لوحات التوزيع الرئيسية ومسارات الكابلات وتصحيح معامل القدرة على مراحل.'],
                'type' => ['en' => 'LV Distribution', 'ar' => 'توزيع جهد منخفض'],
                'city' => ['en' => 'Mussafah, Abu Dhabi', 'ar' => 'مصفح، أبوظبي'],
                'emirate' => 'abu-dhabi',
                'lat' => 24.3550,
                'lng' => 54.5050,
                'capacity' => '2.5 MVA',
                'scope' => ['en' => 'Supply, installation & testing', 'ar' => 'توريد وتركيب واختبار'],
                'system' => ['en' => 'Main distribution boards', 'ar' => 'لوحات التوزيع الرئيسية'],
                'solution' => ['en' => 'Electrical upgrade', 'ar' => 'تحديث كهربائي'],
                'standards' => ['en' => 'ADDC regulations', 'ar' => 'لوائح أبوظبي للتوزيع'],
                'cover' => $img['elec4'],
                'gallery' => [$img['elec4'], $img['elec1'], $img['elec2'], $img['elec3']],
            ],
            [
                'slug' => 'warehouse-solar-jebel-ali',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2025,
                'sort_order' => 4,
                'title' => ['en' => 'Warehouse Solar Plant', 'ar' => 'محطة شمسية لمستودع'],
                'summary' => ['en' => 'Large-scale rooftop PV on a logistics warehouse offsetting daytime demand.', 'ar' => 'نظام كهروضوئي واسع على سطح مستودع لوجستي يغطي معظم الطلب النهاري.'],
                'description' => ['en' => 'High-capacity rooftop array engineered for a logistics facility in Jebel Ali Free Zone with SCADA monitoring.', 'ar' => 'مصفوفة سطحية عالية القدرة لمنشأة لوجستية في جبل علي مع نظام مراقبة متكامل.'],
                'type' => ['en' => 'Industrial Rooftop Solar', 'ar' => 'طاقة شمسية صناعية'],
                'city' => ['en' => 'Jebel Ali, Dubai', 'ar' => 'جبل علي، دبي'],
                'emirate' => 'dubai',
                'lat' => 24.9857,
                'lng' => 55.0273,
                'capacity' => '1.2 MWp',
                'scope' => ['en' => 'Engineering, procurement & construction', 'ar' => 'الهندسة والتوريد والإنشاء'],
                'system' => ['en' => 'Grid-tied industrial PV', 'ar' => 'نظام كهروضوئي صناعي'],
                'solution' => ['en' => 'Solar EPC', 'ar' => 'تنفيذ طاقة شمسية'],
                'standards' => ['en' => 'JAFZA & DEWA', 'ar' => 'جافزا وديوا'],
                'cover' => $img['solar3'],
                'gallery' => [$img['solar3'], $img['solar1'], $img['elec2']],
            ],
            [
                'slug' => 'substation-maintenance-sharjah',
                'category' => 'maintenance',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 5,
                'title' => ['en' => 'Preventive Electrical Maintenance', 'ar' => 'صيانة كهربائية وقائية'],
                'summary' => ['en' => 'Annual preventive maintenance and thermal imaging for commercial towers.', 'ar' => 'صيانة وقائية سنوية وفحص حراري للأبراج التجارية.'],
                'description' => ['en' => 'Scheduled maintenance contract covering infrared thermography, switchgear servicing and breaker testing.', 'ar' => 'عقد صيانة دوري يشمل التصوير الحراري وصيانة لوحات التوزيع واختبار القواطع.'],
                'type' => ['en' => 'Annual O&M Contract', 'ar' => 'عقد تشغيل وصيانة سنوي'],
                'city' => ['en' => 'Al Majaz, Sharjah', 'ar' => 'المجاز، الشارقة'],
                'emirate' => 'sharjah',
                'lat' => 25.3290,
                'lng' => 55.3880,
                'capacity' => '3 Towers',
                'scope' => ['en' => 'Testing, thermography & servicing', 'ar' => 'اختبار وفحص حراري وصيانة'],
                'system' => ['en' => 'MV / LV switchgear', 'ar' => 'لوحات الجهد المتوسط والمنخفض'],
                'solution' => ['en' => 'Preventive O&M', 'ar' => 'صيانة وقائية'],
                'standards' => ['en' => 'SEWA & ISO 45001', 'ar' => 'سيوا ومعايير السلامة'],
                'cover' => $img['elec3'],
                'gallery' => [$img['elec3'], $img['elec1'], $img['elec4']],
            ],
            [
                'slug' => 'carport-solar-masdar',
                'category' => 'solar',
                'status' => 'ongoing',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 6,
                'title' => ['en' => 'Solar Carport Canopy', 'ar' => 'مظلات مواقف سيارات شمسية'],
                'summary' => ['en' => 'Dual-purpose shaded parking and clean power generation for an office complex.', 'ar' => 'مواقف سيارات مظللة تولد طاقة نظيفة لمجمع مكاتب.'],
                'description' => ['en' => 'Steel carport structures fitted with bifacial solar modules and EV-charger readiness for 140 parking bays.', 'ar' => 'هياكل فولاذية لمواقف السيارات مزودة بألواح شمسية ثنائية الوجه وتجهيز شواحن سيارات كهربائية.'],
                'type' => ['en' => 'Solar Carport', 'ar' => 'مظلة شمسية'],
                'city' => ['en' => 'Masdar City, Abu Dhabi', 'ar' => 'مدينة مصدر، أبوظبي'],
                'emirate' => 'abu-dhabi',
                'lat' => 24.4268,
                'lng' => 54.6147,
                'capacity' => '320 kWp',
                'scope' => ['en' => 'Design, civil & electrical', 'ar' => 'تصميم وأعمال مدنية وكهربائية'],
                'system' => ['en' => 'Bifacial carport PV', 'ar' => 'ألواح ثنائية الوجه'],
                'solution' => ['en' => 'Solar & EV readiness', 'ar' => 'طاقة شمسية وشواحن'],
                'standards' => ['en' => 'Estidama & ADDC', 'ar' => 'استدامة وأبوظبي للتوزيع'],
                'cover' => $img['solar4'],
                'gallery' => [$img['solar4'], $img['solar2'], $img['solar5']],
            ],
        ];

        foreach ($projects as $proj) {
            Project::query()->updateOrCreate(['slug' => $proj['slug']], $proj);
        }
    }
}
