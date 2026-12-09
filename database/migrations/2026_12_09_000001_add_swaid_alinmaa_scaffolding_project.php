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
            'slug' => 'swaid-alinmaa-scaffolding-22kw-offgrid-solar',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'abu-dhabi',
            'lat' => 24.3405844,
            'lng' => 54.9037007,
            'capacity' => '22 kW • 66 kWh Backup • 36 Panels',
            'client_name' => 'Swaid Alinmaa Scaffolding Trading',
            'title' => [
                'en' => 'Swaid Alinmaa Scaffolding Trading — 22 kW Off-Grid Solar & 66 kWh Storage',
                'ar' => 'منظومة طاقة شمسية مستقلة 22 كيلوواط وتخزين 66 كيلوواط/ساعة — سويد الإنماء لتجارة السقالات',
            ],
            'summary' => [
                'en' => 'Complete 22 kW off-grid commercial solar power and 66 kWh lithium battery backup system with 36 elevated canopy solar panels and dual SparTec inverters in Abu Dhabi.',
                'ar' => 'نظام طاقة شمسية تجاري مستقل عن الشبكة (Off-Grid) بقدرة 22 كيلوواط وسعة تخزين احتياطية 66 كيلوواط/ساعة مع 36 لوحاً شمسياً وإنفرترات SparTec لشركة سويد الإنماء لتجارة السقالات في أبوظبي.',
            ],
            'description' => [
                'en' => 'Turnkey design, steel canopy structure installation, supply, and commissioning of an off-grid solar PV and battery backup facility for Swaid Alinmaa Scaffolding Trading in Abu Dhabi. The system features 36 high-efficiency solar panels mounted on an elevated industrial canopy feeding dual SparTec inverters rated at 22 kW total, paired with 66 kWh of SparTec lithium battery storage and Syrian Solution AC/DC protection boards for uninterrupted 24/7 yard and office operations.',
                'ar' => 'تنفيذ متكامل يشمل التصميم وتصنيع المظلة المعدنية المرتفعة والتوريد والتركيب والتشغيل لمنظومة طاقة شمسية وتخزين طاقة مستقلة عن الشبكة (Off-Grid) لصالح شركة سويد الإنماء لتجارة السقالات في إمارة أبوظبي. يتكون المشروع من 36 لوحاً شمسياً عالي الكفاءة، وجهازي إنفرتر SparTec بقدرة إجمالية 22 كيلوواط، وبنك بطاريات ليثيوم SparTec بسعة تخزين احتياطية 66 كيلوواط/ساعة مع لوحات حماية وتوزيع لتشغيل الساحة والمكاتب على مدار الساعة دون انقطاع.',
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
                'en' => 'Design, high-clearance steel canopy, supply, installation & commissioning',
                'ar' => 'تصميم ومظلة معدنية مرتفعة وتوريد وتركيب وتشغيل',
            ],
            'system' => [
                'en' => '36 Solar Panels + Dual SparTec Inverters (22 kW) + 66 kWh SparTec Lithium Battery Bank',
                'ar' => '36 لوح شمسي + 2 إنفرتر SparTec بقدرة 22 kW + بطاريات ليثيوم 66 kWh',
            ],
            'solution' => [
                'en' => '24/7 off-grid industrial yard & office power with 66 kWh backup',
                'ar' => 'تغذية كهربائية مستقلة على مدار الساعة مع تخزين احتياطي 66 kWh',
            ],
            'standards' => [
                'en' => 'IEC & Abu Dhabi Off-Grid Electrical Safety Standards',
                'ar' => 'معايير IEC ومتطلبات السلامة الكهربائية بأبوظبي',
            ],
            'cover' => '/uploads/projects/swaid-alinmaa-scaffolding/01-solar-canopy-cover.jpeg',
            'gallery' => [
                '/uploads/projects/swaid-alinmaa-scaffolding/01-solar-canopy-cover.jpeg',
                '/uploads/projects/swaid-alinmaa-scaffolding/02-spartec-22kw-inverters-66kwh-batteries.jpeg',
                '/uploads/projects/swaid-alinmaa-scaffolding/03-syrian-solution-commissioning.jpeg',
                '/uploads/projects/swaid-alinmaa-scaffolding/04-power-room-overview.jpeg',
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

        $project = Project::query()->where('slug', 'swaid-alinmaa-scaffolding-22kw-offgrid-solar')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
