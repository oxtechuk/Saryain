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
            'slug' => 'abraj-elmostakbal-scaffolding-33kw-offgrid-solar',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'abu-dhabi',
            'lat' => 24.3427830,
            'lng' => 54.9070854,
            'capacity' => '33 kW (3-Phase) • 100 kWh Backup • 54 Panels',
            'client_name' => 'Abraj Elmostakbal Scaffolding',
            'title' => [
                'en' => 'Abraj Elmostakbal Scaffolding — 33 kW 3-Phase Off-Grid Solar & 100 kWh Storage',
                'ar' => 'منظومة طاقة شمسية ثلاثية الطور 33 كيلوواط وتخزين 100 كيلوواط/ساعة — أبراج المستقبل للسقالات',
            ],
            'summary' => [
                'en' => 'Complete 33 kW three-phase off-grid solar PV and 100 kWh battery backup plant with 54 high-efficiency solar panels powering a labour camp and workshop in Al Faya, Abu Dhabi.',
                'ar' => 'نظام طاقة شمسية ثلاثي الطور مستقل عن الشبكة (Off-Grid 3-Phase) بقدرة 33 كيلوواط وسعة تخزين احتياطية 100 كيلوواط/ساعة مع 54 لوحاً شمسياً لتشغيل سكن العمال والورشة لشركة أبراج المستقبل للسقالات في أبوظبي.',
            ],
            'description' => [
                'en' => 'Turnkey engineering, supply, installation, and commissioning of a 33 kW rated three-phase off-grid solar PV and 100 kWh lithium battery backup system for Abraj Elmostakbal Scaffolding labour camp and industrial workshop in Al Faya, Abu Dhabi. Equipped with 54 high-efficiency solar panels, the three-phase system delivers continuous 24/7 power for air conditioning, workshop machinery, and residential camp loads without grid or diesel dependency.',
                'ar' => 'تنفيذ متكامل يشمل التصميم والتوريد والتركيب والتشغيل لمنظومة طاقة شمسية ثلاثية الطور مستقلة عن الشبكة (Off-Grid 3-Phase) بقدرة 33 كيلوواط وسعة تخزين احتياطية 100 كيلوواط/ساعة لصالح سكن العمال وورشة شركة أبراج المستقبل للسقالات في منطقة الفاية بإمارة أبوظبي. يضم النظام 54 لوحاً شمسياً عالي الكفاءة لتأمين تغذية كهربائية مستمرة على مدار الساعة لمعدات الورشة والتكييف ومرافق السكن.',
            ],
            'type' => [
                'en' => 'Off-Grid 3-Phase Solar & BESS',
                'ar' => 'طاقة شمسية ثلاثية الطور مستقلة وتخزين',
            ],
            'city' => [
                'en' => 'Al Faya, Abu Dhabi',
                'ar' => 'الفاية، أبوظبي',
            ],
            'scope' => [
                'en' => 'Design, supply, 3-phase installation & commissioning',
                'ar' => 'تصميم وتوريد وتركيب ثلاثي الطور وتشغيل متكامل',
            ],
            'system' => [
                'en' => '54 Solar Panels + 33 kW 3-Phase Off-Grid Inverter System + 100 kWh Battery Backup',
                'ar' => '54 لوح شمسي + نظام إنفرتر 3 فاز بقدرة 33 kW + بطاريات تخزين 100 kWh',
            ],
            'solution' => [
                'en' => '24/7 off-grid 3-phase power for labour camp & industrial workshop',
                'ar' => 'تغذية كهربائية مستقلة 3 فاز لسكن العمال والورشة على مدار الساعة',
            ],
            'standards' => [
                'en' => 'IEC & Abu Dhabi 3-Phase Electrical Safety Standards',
                'ar' => 'معايير IEC ومتطلبات السلامة الكهربائية بأبوظبي',
            ],
            'cover' => '/uploads/projects/abraj-elmostakbal-scaffolding/01-cover.jpg',
            'gallery' => [
                '/uploads/projects/abraj-elmostakbal-scaffolding/01-cover.jpg',
                '/uploads/projects/abraj-elmostakbal-scaffolding/02-photo.jpg',
                '/uploads/projects/abraj-elmostakbal-scaffolding/03-photo.jpg',
                '/uploads/projects/abraj-elmostakbal-scaffolding/04-photo.jpg',
                '/uploads/projects/abraj-elmostakbal-scaffolding/05-photo.jpg',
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

        $project = Project::query()->where('slug', 'abraj-elmostakbal-scaffolding-33kw-offgrid-solar')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
