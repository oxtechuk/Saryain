<?php

use App\Models\MediaItem;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        SiteSetting::setValue('whatsapp_number', '+971567997344', 'general');
        SiteSetting::setValue('contact_phone', '+971 56 799 7344', 'general');

        $projects = [
            [
                'slug' => 'al-hail-island-solar-power-plant',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 0,
                'emirate' => 'abu-dhabi',
                'lat' => 24.386547,
                'lng' => 53.424173,
                'capacity' => 'Off-Grid Solar + LiFePO4 Storage',
                'client_name' => 'Al Hail Island',
                'title' => [
                    'en' => 'Al Hail Island Off-Grid Solar & Storage Plant',
                    'ar' => 'محطة الطاقة الشمسية وتخزين الطاقة — جزيرة الحيل',
                ],
                'summary' => [
                    'en' => 'Coastal ground-mounted solar PV plant integrated with Swift Premium inverters, LiFePO4 battery storage, and SMA Sunny Island Multicluster distribution on Al Hail Island, Abu Dhabi.',
                    'ar' => 'محطة طاقة شمسية أرضية ساحلية متكاملة مع منظومة إنفرترات Swift Premium وبنوك بطاريات ليثيوم LiFePO4 ولوحة SMA Sunny Island لتوفير طاقة مستدامة في جزيرة الحيل بأبوظبي.',
                ],
                'description' => [
                    'en' => 'Complete engineering, supply, installation, and commissioning of an island off-grid solar PV and energy storage facility on Al Hail Island, Abu Dhabi. The system combines fenced ground-mounted photovoltaic arrays built for coastal marine environments with dedicated indoor power rooms housing multiple Swift Premium inverters, Swift LiFePO4 48V 600Ah lithium battery banks, and an SMA Sunny Island Multicluster distribution cabinet for reliable 24/7 power.',
                    'ar' => 'تنفيذ متكامل لمحطة طاقة شمسية أرضية ومنظومة تخزين طاقة مستقلة عن الشبكة في جزيرة الحيل بإمارة أبوظبي. يجمع المشروع بين مصفوفات الألواح الشمسية الأرضية المصممة للأجواء البحرية والساحلية، وغرف طاقة مجهزة بمجموعة إنفرترات Swift Premium وبنوك بطاريات ليثيوم Swift LiFePO4 بجهد 48 فولت وسعة 600 أمبير/ساعة، مع لوحة توزيع SMA Sunny Island Multicluster لضمان تغذية كهربائية مستقرة على مدار الساعة.',
                ],
                'type' => [
                    'en' => 'Off-Grid Island Solar & BESS',
                    'ar' => 'طاقة شمسية مستقلة وتخزين بطاريات',
                ],
                'city' => [
                    'en' => 'Al Hail Island, Abu Dhabi',
                    'ar' => 'جزيرة الحيل، أبوظبي',
                ],
                'scope' => [
                    'en' => 'Design, supply, installation & commissioning',
                    'ar' => 'تصميم وتوريد وتركيب وتشغيل',
                ],
                'system' => [
                    'en' => 'Ground-mounted PV, Swift Premium inverters, LiFePO4 48V 600Ah battery banks & SMA Sunny Island Multicluster',
                    'ar' => 'ألواح شمسية أرضية، إنفرترات Swift Premium، بطاريات LiFePO4 48V 600Ah ولوحة SMA Sunny Island',
                ],
                'solution' => [
                    'en' => 'Off-grid island solar & battery energy storage',
                    'ar' => 'طاقة شمسية مستقلة وتخزين طاقة للجزر',
                ],
                'standards' => [
                    'en' => 'IEC & Abu Dhabi Electrical Standards',
                    'ar' => 'معايير IEC واللوائح الكهربائية بأبوظبي',
                ],
                'cover' => '/uploads/projects/al-hail-island/01-solar-array-cover.jpeg',
                'gallery' => [
                    '/uploads/projects/al-hail-island/01-solar-array-cover.jpeg',
                    '/uploads/projects/al-hail-island/02-swift-inverters-batteries-1.jpeg',
                    '/uploads/projects/al-hail-island/03-swift-inverters-batteries-2.jpeg',
                    '/uploads/projects/al-hail-island/04-power-room-wall.jpeg',
                    '/uploads/projects/al-hail-island/05-sma-multicluster-box.jpeg',
                    '/uploads/projects/al-hail-island/06-solar-field-1.jpeg',
                    '/uploads/projects/al-hail-island/07-coastal-view.jpeg',
                    '/uploads/projects/al-hail-island/08-solar-field-2.jpeg',
                ],
                'videos' => [
                    [
                        'url' => '/uploads/projects/al-hail-island/tour.mp4',
                        'title' => 'Al Hail Island Solar Plant Tour',
                        'type' => 'upload',
                    ],
                ],
            ],
            [
                'slug' => 'masafi-farm-solar-irrigation-system',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 0,
                'emirate' => 'fujairah',
                'lat' => 25.316751,
                'lng' => 56.175061,
                'capacity' => 'Agricultural Solar PV (3-Phase)',
                'client_name' => 'Masafi Farm',
                'title' => [
                    'en' => 'Masafi Farm Solar Irrigation & Power System',
                    'ar' => 'نظام الطاقة الشمسية الزراعي — مزرعة مسافي',
                ],
                'summary' => [
                    'en' => 'Agricultural rooftop solar PV system with a three-phase Growatt inverter powering deep-well irrigation pumps and reducing diesel generator consumption in Masafi.',
                    'ar' => 'نظام طاقة شمسية زراعي على سطح مظلة المزرعة مزود بإنفرتر Growatt ثلاثي الطور لتشغيل مضخات الري والغطاس وتقليل استهلاك الديزل في مسافي.',
                ],
                'description' => [
                    'en' => 'Supply, installation, and commissioning of an agricultural solar PV power system at Masafi Farm. High-efficiency solar panels mounted across the farm shed roof feed a three-phase Growatt solar inverter integrated with generator backup, covering up to 90% of the submersible well pump load and significantly cutting daily fuel costs.',
                    'ar' => 'توريد وتركيب وتشغيل منظومة طاقة شمسية زراعية متكاملة في مزرعة مسافي. تم تثبيت مصفوفات الألواح الشمسية عالية الكفاءة على سطح مظلة المزرعة وربطها بإنفرتر Growatt ثلاثي الطور بالتكامل مع المولّد الاحتياطي، مما يغطي نحو 90% من أحمال مضخة البئر الغاطسة ويخفض استهلاك الديزل بشكل كبير.',
                ],
                'type' => [
                    'en' => 'Agricultural Solar & Pumping',
                    'ar' => 'طاقة شمسية زراعية وتشغيل مضخات',
                ],
                'city' => [
                    'en' => 'Masafi, Fujairah',
                    'ar' => 'مسافي، الفجيرة',
                ],
                'scope' => [
                    'en' => 'Design, supply, installation & testing',
                    'ar' => 'تصميم وتوريد وتركيب واختبار',
                ],
                'system' => [
                    'en' => 'Shed-mounted Solar PV, Growatt 3-Phase Inverter & Hybrid Generator Integration',
                    'ar' => 'ألواح شمسية على السطح، إنفرتر Growatt ثلاثي الطور وربط هجين مع المولّد',
                ],
                'solution' => [
                    'en' => 'Solar water pumping & fuel-saving agricultural power',
                    'ar' => 'تشغيل مضخات الري بالطاقة الشمسية وتوفير الوقود',
                ],
                'standards' => [
                    'en' => 'IEC & UAE Electrical Standards',
                    'ar' => 'معايير IEC واللوائح الكهربائية بالإمارات',
                ],
                'cover' => '/uploads/projects/masafi-farm/01-shed-solar-cover.jpeg',
                'gallery' => [
                    '/uploads/projects/masafi-farm/01-shed-solar-cover.jpeg',
                    '/uploads/projects/masafi-farm/02-panels-mountains.jpeg',
                    '/uploads/projects/masafi-farm/03-array-rows.jpeg',
                    '/uploads/projects/masafi-farm/04-array-angle.jpeg',
                    '/uploads/projects/masafi-farm/05-roof-overview.jpeg',
                    '/uploads/projects/masafi-farm/06-panorama.jpeg',
                ],
                'videos' => [
                    [
                        'url' => '/uploads/projects/masafi-farm/growatt-pump-operation.mp4',
                        'title' => 'Masafi Farm Growatt Inverter & Pump Operation',
                        'type' => 'upload',
                    ],
                ],
            ],
            [
                'slug' => 'razyne-private-place-desert-solar-storage',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 0,
                'emirate' => 'abu-dhabi',
                'lat' => 23.689527,
                'lng' => 54.877382,
                'capacity' => '61.44 kWh LiFePO4 Storage + Solar PV',
                'client_name' => 'Razyne Private Place',
                'title' => [
                    'en' => 'Razyne Private Desert Retreat — Off-Grid Solar & Storage',
                    'ar' => 'منظومة الطاقة الشمسية وتخزين البطاريات — استراحة خاصة بالرزين',
                ],
                'summary' => [
                    'en' => 'Turnkey desert off-grid solar PV and 61.44 kWh LiFePO4 battery storage system with a Deye hybrid inverter powering a private retreat in Razeen, Abu Dhabi.',
                    'ar' => 'منظومة طاقة شمسية صحراوية متكاملة ومستقلة عن الشبكة بقدرة تخزين 61.44 كيلوواط/ساعة من بطاريات الليثيوم مع إنفرتر Deye هجين لتشغيل استراحة خاصة في الرزين بأبوظبي.',
                ],
                'description' => [
                    'en' => 'Complete engineering, logistics, supply, and commissioning of an off-grid solar PV and lithium energy storage plant for a remote private retreat in the Razeen desert, Abu Dhabi. The installation features four elevated ground-mounted photovoltaic arrays paired with a three-phase Deye hybrid inverter, 4x Go Green 51.2V 300Ah (15.36 kWh each, 61.44 kWh total) LiFePO4 battery modules, full AC/DC protection panels, and manual changeover isolation for dependable off-grid living.',
                    'ar' => 'تنفيذ متكامل لمنظومة طاقة شمسية وتخزين بطاريات مستقلة عن الشبكة لموقع خاص في صحراء الرزين بإمارة أبوظبي. يتكون المشروع من أربع مصفوفات ألواح شمسية أرضية مرتفعة مربوطة بإنفرتر Deye هجين ثلاثي الطور، مع 4 بطاريات ليثيوم Go Green LiFePO4 بجهد 51.2 فولت وسعة 300 أمبير/ساعة لكل بطارية (إجمالي 61.44 كيلوواط/ساعة)، ولوحات حماية وتوزيع ومفتاح تحويل لضمان تشغيل مستمر وموثوق في البيئة الصحراوية.',
                ],
                'type' => [
                    'en' => 'Off-Grid Desert Solar & Storage',
                    'ar' => 'طاقة شمسية صحراوية مستقلة وتخزين',
                ],
                'city' => [
                    'en' => 'Razeen, Abu Dhabi',
                    'ar' => 'الرزين، أبوظبي',
                ],
                'scope' => [
                    'en' => 'Design, desert logistics, supply, installation & commissioning',
                    'ar' => 'تصميم ونقل وتوريد وتركيب وتشغيل متكامل',
                ],
                'system' => [
                    'en' => 'Ground-mounted Solar PV + Deye Hybrid Inverter + 4x 15.36 kWh (61.44 kWh) LiFePO4 Batteries',
                    'ar' => 'ألواح شمسية أرضية + إنفرتر Deye هجين + 4 بطاريات LiFePO4 بسعة إجمالية 61.44 kWh',
                ],
                'solution' => [
                    'en' => 'Off-grid desert solar power & lithium BESS',
                    'ar' => 'طاقة شمسية صحراوية مستقلة وتخزين ليثيوم',
                ],
                'standards' => [
                    'en' => 'IEC & Abu Dhabi Electrical Standards',
                    'ar' => 'معايير IEC واللوائح الكهربائية بأبوظبي',
                ],
                'cover' => '/uploads/projects/razyne-private-place/01-desert-solar-cover.jpeg',
                'gallery' => [
                    '/uploads/projects/razyne-private-place/01-desert-solar-cover.jpeg',
                    '/uploads/projects/razyne-private-place/02-ground-arrays.jpeg',
                    '/uploads/projects/razyne-private-place/03-site-overview.jpeg',
                    '/uploads/projects/razyne-private-place/04-desert-installation.jpeg',
                    '/uploads/projects/razyne-private-place/05-deye-inverter-lifepo4-batteries.jpeg',
                    '/uploads/projects/razyne-private-place/06-deye-inverter-panels.jpeg',
                ],
                'videos' => [],
            ],
            [
                'slug' => 'arki-glazing-factory-industrial-rooftop-solar',
                'category' => 'solar',
                'status' => 'completed',
                'featured' => true,
                'is_published' => true,
                'year' => 2026,
                'sort_order' => 0,
                'emirate' => 'sharjah',
                'lat' => 25.3446303,
                'lng' => 55.6267826,
                'capacity' => 'Industrial Rooftop Solar PV',
                'client_name' => 'Arki Glazing Aluminium Works',
                'title' => [
                    'en' => 'Arki Glazing Factory — Industrial Rooftop Solar PV',
                    'ar' => 'مشروع الطاقة الشمسية الصناعي — مصنع أركي للزجاج والألمنيوم',
                ],
                'summary' => [
                    'en' => 'Flush-mounted industrial rooftop solar PV installation engineered around roof skylights and ventilation for Arki Glazing Aluminium Works in Al Sajaa, Sharjah.',
                    'ar' => 'نظام طاقة شمسية صناعي على السقف المعدني لمصنع أركي للزجاج والألمنيوم في منطقة السجع الصناعية بالشارقة لتقليل استهلاك الطاقة التشغيلية.',
                ],
                'description' => [
                    'en' => 'Engineering, supply, and installation of a commercial/industrial rooftop solar photovoltaic system on the corrugated steel roof of Arki Glazing Aluminium Works in Al Sajaa Industrial Area, Sharjah. The custom rail layout integrates cleanly around existing roof skylights, ventilation fans, and maintenance walkways with dedicated cable tray routing for maximum energy yield and safe O&M access.',
                    'ar' => 'تصميم وتوريد وتركيب نظام طاقة شمسية صناعي متكامل على السقف المعدني لمصنع أركي للزجاج والألمنيوم في المنطقة الصناعية السجع بالشارقة. تم تنفيذ التوزيع الهندسي للألواح الشمسية ومسارات الكابلات بعناية حول فتحات الإضاءة الطبيعية ومراوح التهوية وممرات الصيانة لتحقيق أعلى إنتاجية وأمان تشغيلي.',
                ],
                'type' => [
                    'en' => 'Industrial Rooftop Solar',
                    'ar' => 'طاقة شمسية صناعية على السطح',
                ],
                'city' => [
                    'en' => 'Al Sajaa Industrial Area, Sharjah',
                    'ar' => 'السجع الصناعية، الشارقة',
                ],
                'scope' => [
                    'en' => 'Engineering, supply, rooftop mounting & electrical cabling',
                    'ar' => 'تصميم وتوريد وتثبيت الألواح وتمديدات الكابلات',
                ],
                'system' => [
                    'en' => 'Corrugated Metal Roof Solar PV with Dedicated Cable Tray & Walkways',
                    'ar' => 'ألواح شمسية على سقف معدني مع مسارات كابلات وممرات صيانة',
                ],
                'solution' => [
                    'en' => 'Industrial daytime peak-shaving solar PV',
                    'ar' => 'طاقة شمسية صناعية لتغطية الأحمال النهارية',
                ],
                'standards' => [
                    'en' => 'SEWA & IEC Industrial Standards',
                    'ar' => 'معايير سيوا (SEWA) ومعايير IEC',
                ],
                'cover' => '/uploads/projects/arki-glazing-factory/01-rooftop-cover.jpeg',
                'gallery' => [
                    '/uploads/projects/arki-glazing-factory/01-rooftop-cover.jpeg',
                    '/uploads/projects/arki-glazing-factory/02-rooftop-view.jpeg',
                ],
                'videos' => [
                    [
                        'url' => '/uploads/projects/arki-glazing-factory/rooftop-tour.mp4',
                        'title' => 'Arki Glazing Factory Rooftop Solar Array',
                        'type' => 'upload',
                    ],
                ],
            ],
        ];

        foreach ($projects as $projData) {
            $project = Project::query()->updateOrCreate(['slug' => $projData['slug']], $projData);

            MediaItem::query()->where('project_id', $project->id)->delete();

            foreach ($projData['gallery'] as $idx => $relPath) {
                $absPath = public_path(ltrim($relPath, '/'));
                MediaItem::create([
                    'title' => $projData['title']['en'].' - Photo #'.($idx + 1),
                    'type' => 'image',
                    'disk' => 'public',
                    'path' => $relPath,
                    'mime_type' => 'image/jpeg',
                    'size_bytes' => is_file($absPath) ? filesize($absPath) : 0,
                    'project_id' => $project->id,
                ]);
            }

            foreach ($projData['videos'] as $vid) {
                $relPath = $vid['url'];
                $absPath = public_path(ltrim($relPath, '/'));
                MediaItem::create([
                    'title' => $vid['title'],
                    'type' => 'video',
                    'disk' => 'public',
                    'path' => $relPath,
                    'mime_type' => 'video/mp4',
                    'size_bytes' => is_file($absPath) ? filesize($absPath) : 0,
                    'project_id' => $project->id,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $slugs = [
            'al-hail-island-solar-power-plant',
            'masafi-farm-solar-irrigation-system',
            'razyne-private-place-desert-solar-storage',
            'arki-glazing-factory-industrial-rooftop-solar',
        ];

        $ids = Project::query()->whereIn('slug', $slugs)->pluck('id');
        MediaItem::query()->whereIn('project_id', $ids)->delete();
        Project::query()->whereIn('id', $ids)->delete();
    }
};
