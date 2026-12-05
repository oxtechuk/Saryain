<?php

use App\Models\MediaItem;
use App\Models\Project;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $projData = [
            'slug' => 'wadi-al-mulla-solar-submersible-pump',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'ras-al-khaimah',
            'lat' => 25.7523919,
            'lng' => 56.0107000,
            'capacity' => '15 kW Inverter • 30 Panels • 10 HP Pump',
            'client_name' => 'Wadi Al Mulla',
            'title' => [
                'en' => 'Wadi Al Mulla — Solar Submersible Pumping System',
                'ar' => 'منظومة تشغيل مضخة غاطسة بالطاقة الشمسية — وادي الملا',
            ],
            'summary' => [
                'en' => 'Off-grid ground-mounted solar water pumping system featuring 30 high-efficiency PV modules and a 15 kW solar inverter driving a 10 HP submersible well pump in Wadi Al Mulla, Ras Al Khaimah.',
                'ar' => 'منظومة طاقة شمسية أرضية لتشغيل مضخة بئر غاطسة بقوة 10 حصان عبر 30 لوحاً شمسياً وإنفرتر بقدرة 15 كيلوواط في منطقة وادي الملا برأس الخيمة.',
            ],
            'description' => [
                'en' => 'Design, supply, steel structure fabrication, and commissioning of a standalone solar water pumping system in Wadi Al Mulla, Ras Al Khaimah. Two heavy-duty ground-mounted steel arrays holding 30 monocrystalline solar panels power a 15 kW solar pump inverter to operate a 10 HP deep-well submersible pump reliably throughout the day with zero fuel consumption.',
                'ar' => 'تصميم وتوريد وتصنيع الهياكل المعدنية وتشغيل منظومة ضخ مياه بالطاقة الشمسية مستقلة عن الشبكة في منطقة وادي الملا بإمارة رأس الخيمة. يتكون النظام من مصفوفتين أرضيتين تضمّان 30 لوحاً شمسياً عالي الكفاءة مربوطة بإنفرتر بقدرة 15 كيلوواط لتشغيل مضخة غاطسة بقوة 10 حصان بكفاءة عالية طوال ساعات النهار دون أي استهلاك للوقود.',
            ],
            'type' => [
                'en' => 'Solar Water Pumping (10 HP)',
                'ar' => 'ضخ مياه بالطاقة الشمسية (10 حصان)',
            ],
            'city' => [
                'en' => 'Wadi Al Mulla, Ras Al Khaimah',
                'ar' => 'وادي الملا، رأس الخيمة',
            ],
            'scope' => [
                'en' => 'Design, steel structure, supply, installation & commissioning',
                'ar' => 'تصميم وتصنيع هياكل وتوريد وتركيب وتشغيل',
            ],
            'system' => [
                'en' => '30 Ground-Mounted Solar Panels + 15 kW Solar Inverter + 10 HP Submersible Pump',
                'ar' => '30 لوح شمسي أرضي + إنفرتر 15 كيلوواط + غطاس 10 حصان',
            ],
            'solution' => [
                'en' => 'Off-grid solar deep-well water pumping',
                'ar' => 'تشغيل الآبار والمضخات الغاطسة بالطاقة الشمسية',
            ],
            'standards' => [
                'en' => 'IEC & UAE Solar Pumping Standards',
                'ar' => 'معايير IEC والمواصفات الفنية لأنظمة الضخ الشمسي',
            ],
            'cover' => '/uploads/projects/wadi-al-mulla/01-wadi-solar-cover.jpeg',
            'gallery' => [
                '/uploads/projects/wadi-al-mulla/01-wadi-solar-cover.jpeg',
                '/uploads/projects/wadi-al-mulla/02-solar-arrays-wide.jpeg',
                '/uploads/projects/wadi-al-mulla/03-panels-mountains-1.jpeg',
                '/uploads/projects/wadi-al-mulla/04-panels-mountains-2.jpeg',
            ],
            'videos' => [],
        ];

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
                'size_bytes' => is_file($absPath) ? (filesize($absPath) ?: 0) : 0,
                'project_id' => $project->id,
            ]);
        }
    }

    public function down(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $project = Project::query()->where('slug', 'wadi-al-mulla-solar-submersible-pump')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
