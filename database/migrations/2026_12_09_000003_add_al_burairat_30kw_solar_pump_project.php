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
            'slug' => 'al-burairat-30kw-solar-pumping-system',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'ras-al-khaimah',
            'lat' => 25.7548264,
            'lng' => 56.0101428,
            'capacity' => '30 kW • 78 Solar Panels • 30 HP Pump',
            'client_name' => 'Al Burairat Agricultural Farm',
            'title' => [
                'en' => 'Al Burairat — 30 kW Solar Water Pumping System (30 HP)',
                'ar' => 'محطة ضخ مياه بالطاقة الشمسية بقدرة 30 كيلوواط (30 حصان) — البريرات',
            ],
            'summary' => [
                'en' => 'High-capacity 30 kW solar water pumping plant equipped with 78 high-efficiency solar panels driving 30 HP total submersible pumping capacity in Al Burairat, Ras Al Khaimah.',
                'ar' => 'منظومة ضخ مياه زراعية بالطاقة الشمسية بقدرة 30 كيلوواط تضم 78 لوحاً شمسياً لتشغيل مضخات بإجمالي قدرة 30 حصان في منطقة البريرات برأس الخيمة.',
            ],
            'description' => [
                'en' => 'Engineering, supply, structural mounting, and commissioning of a 30 kW rated standalone solar water pumping system in Al Burairat, Ras Al Khaimah. Powered by 78 high-efficiency photovoltaic panels, the installation operates 30 HP of total water pumping power reliably throughout daylight hours with zero fuel costs.',
                'ar' => 'تصميم وتوريد وتركيب وتشغيل محطة ضخ مياه بالطاقة الشمسية مستقلة بقدرة 30 كيلوواط في منطقة البريرات بإمارة رأس الخيمة. يعتمد النظام على 78 لوحاً شمسياً عالي الكفاءة لتشغيل مضخات مياه بإجمالي قدرة 30 حصان بكفاءة واستقرار طوال ساعات النهار دون استهلاك وقود.',
            ],
            'type' => [
                'en' => 'Solar Water Pumping (30 HP)',
                'ar' => 'ضخ مياه بالطاقة الشمسية (30 حصان)',
            ],
            'city' => [
                'en' => 'Al Burairat, Ras Al Khaimah',
                'ar' => 'البريرات، رأس الخيمة',
            ],
            'scope' => [
                'en' => 'Design, structure, supply, installation & commissioning',
                'ar' => 'تصميم وهياكل وتوريد وتركيب وتشغيل',
            ],
            'system' => [
                'en' => '78 Solar Panels + 30 kW Rated Solar Pump Inverter + 30 HP Total Pumping Power',
                'ar' => '78 لوح شمسي + إنفرتر بقدرة 30 كيلوواط + مضخات بقدرة إجمالية 30 حصان',
            ],
            'solution' => [
                'en' => 'High-volume off-grid agricultural solar water pumping',
                'ar' => 'ضخ مياه زراعي عالي القدرة بالطاقة الشمسية',
            ],
            'standards' => [
                'en' => 'IEC & UAE Solar Pumping Standards',
                'ar' => 'معايير IEC والمواصفات الفنية لأنظمة الضخ الشمسي',
            ],
            'cover' => '/uploads/projects/solar-pump-30kw-78panels/01-cover.jpeg',
            'gallery' => [
                '/uploads/projects/solar-pump-30kw-78panels/01-cover.jpeg',
                '/uploads/projects/solar-pump-30kw-78panels/02-photo.jpeg',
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

        $project = Project::query()->where('slug', 'al-burairat-30kw-solar-pumping-system')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
