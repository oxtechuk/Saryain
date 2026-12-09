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
            'slug' => 'ahla-mawsem-transportation-22kw-offgrid-solar',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'abu-dhabi',
            'lat' => 24.3477760,
            'lng' => 54.9010540,
            'capacity' => '22 kW • 33 kWh Backup • 30 Panels',
            'client_name' => 'Ahla Mawsem Transportation Company',
            'title' => [
                'en' => 'Ahla Mawsem Transportation — 22 kW Off-Grid Solar & 33 kWh Storage',
                'ar' => 'منظومة طاقة شمسية مستقلة 22 كيلوواط وتخزين 33 كيلوواط/ساعة — شركة أحلى موسم للنقليات',
            ],
            'summary' => [
                'en' => 'Turnkey 22 kW off-grid commercial solar power and 33 kWh lithium battery backup system with 30 high-efficiency solar panels for Ahla Mawsem Transportation Company in Abu Dhabi.',
                'ar' => 'نظام طاقة شمسية مستقل عن الشبكة (Off-Grid) بقدرة 22 كيلوواط وسعة تخزين احتياطية 33 كيلوواط/ساعة مع 30 لوحاً شمسياً لصالح شركة أحلى موسم للنقليات في أبوظبي.',
            ],
            'description' => [
                'en' => 'Complete design, supply, installation, and commissioning of a standalone off-grid solar PV and battery backup facility for Ahla Mawsem Transportation Company in Al Faya, Abu Dhabi. The system combines 30 high-efficiency solar modules with 22 kW rated inverter power and 33 kWh of lithium battery storage to deliver reliable 24/7 off-grid electricity for yard operations and offices.',
                'ar' => 'تصميم وتوريد وتركيب وتشغيل منظومة طاقة شمسية وتخزين بطاريات مستقلة عن الشبكة (Off-Grid) لصالح شركة أحلى موسم للنقليات في منطقة الفاية بإمارة أبوظبي. يتكون المشروع من 30 لوحاً شمسياً عالي الكفاءة مع قدرة تشغيلية 22 كيلوواط وسعة تخزين احتياطية 33 كيلوواط/ساعة لتأمين تغذية كهربائية مستمرة وموثوقة على مدار الساعة.',
            ],
            'type' => [
                'en' => 'Off-Grid Commercial Solar & BESS',
                'ar' => 'طاقة شمسية تجارية مستقلة وتخزين بطاريات',
            ],
            'city' => [
                'en' => 'Al Faya, Abu Dhabi',
                'ar' => 'الفاية، أبوظبي',
            ],
            'scope' => [
                'en' => 'Design, supply, installation & commissioning',
                'ar' => 'تصميم وتوريد وتركيب وتشغيل متكامل',
            ],
            'system' => [
                'en' => '30 Solar Panels + 22 kW Off-Grid Inverter System + 33 kWh Lithium Battery Backup',
                'ar' => '30 لوح شمسي + نظام إنفرتر بقدرة 22 kW + بطاريات تخزين 33 kWh',
            ],
            'solution' => [
                'en' => '24/7 off-grid commercial yard & office power with 33 kWh backup',
                'ar' => 'تغذية كهربائية مستقلة على مدار الساعة مع تخزين احتياطي 33 kWh',
            ],
            'standards' => [
                'en' => 'IEC & Abu Dhabi Off-Grid Electrical Safety Standards',
                'ar' => 'معايير IEC ومتطلبات السلامة الكهربائية بأبوظبي',
            ],
            'cover' => '/uploads/projects/ahla-mawsem-transportation/01-cover.jpeg',
            'gallery' => [
                '/uploads/projects/ahla-mawsem-transportation/01-cover.jpeg',
                '/uploads/projects/ahla-mawsem-transportation/02-photo.jpeg',
                '/uploads/projects/ahla-mawsem-transportation/03-photo.jpeg',
                '/uploads/projects/ahla-mawsem-transportation/04-photo.jpeg',
                '/uploads/projects/ahla-mawsem-transportation/05-photo.jpeg',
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

        $project = Project::query()->where('slug', 'ahla-mawsem-transportation-22kw-offgrid-solar')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
