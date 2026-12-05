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
            'slug' => 'agro-group-plant-nursery-125kw-solar',
            'category' => 'solar',
            'status' => 'completed',
            'featured' => true,
            'is_published' => true,
            'year' => 2026,
            'sort_order' => 0,
            'emirate' => 'ras-al-khaimah',
            'lat' => 25.7981489,
            'lng' => 56.0654654,
            'capacity' => '125 kW • 220 Solar Panels (On-Grid / Zero Export)',
            'client_name' => 'Agro Group Plant Nursery',
            'title' => [
                'en' => 'Agro Group Plant Nursery — 125 kW On-Grid Solar Plant',
                'ar' => 'محطة طاقة شمسية بقدرة 125 كيلوواط — مشتل أجرو جروب الزراعي',
            ],
            'summary' => [
                'en' => '125 kW rated on-grid / zero-export commercial agricultural solar PV plant comprising 220 bifacial and rooftop solar panels with Deye 125 kW inverter technology in Ras Al Khaimah.',
                'ar' => 'محطة طاقة شمسية متصلة بالشبكة بنظام عدم التصدير (On-Grid / Zero Export) بقدرة 125 كيلوواط تضم 220 لوحاً شمسياً مع إنفرتر Deye بقدرة 125 كيلوواط لمشتل أجرو جروب في رأس الخيمة.',
            ],
            'description' => [
                'en' => 'Turnkey engineering, custom galvanized steel canopy fabrication, supply, installation, and commissioning of a 125 kW rated on-grid / zero-export solar PV system for Agro Group Plant Nursery in Ras Al Khaimah. Combining rooftop arrays and elevated galvanized steel canopies over irrigation reservoirs, the 220 high-efficiency solar panels feed a 125 kW Deye grid-tied inverter with smart zero-export control to offset daytime nursery cooling, irrigation, and facility loads.',
                'ar' => 'تصميم وتوريد وتصنيع الهياكل المعدنية المجلفنة وتركيب وتشغيل محطة طاقة شمسية متصلة بالشبكة مع التحكم بعدم التصدير (On-Grid / Zero Export) بقدرة 125 كيلوواط لصالح مشتل أجرو جروب الزراعي في إمارة رأس الخيمة. يضم المشروع 220 لوحاً شمسياً موزعة على الأسطح ومظلات فولاذية مرتفعة فوق خزانات ومضخات الري، مربوطة بإنفرتر Deye بقدرة 125 كيلوواط لتغطية الأحمال النهارية للتبريد والري والتشغيل بكفاءة وموثوقية عالية.',
            ],
            'type' => [
                'en' => 'On-Grid / Zero Export Solar PV',
                'ar' => 'طاقة شمسية متصلة بالشبكة (Zero Export)',
            ],
            'city' => [
                'en' => 'Ras Al Khaimah',
                'ar' => 'رأس الخيمة',
            ],
            'scope' => [
                'en' => 'EPC: Design, galvanized steel canopies, supply, installation & commissioning',
                'ar' => 'تصميم وتصنيع مظلات مجلفنة وتوريد وتركيب وتشغيل متكامل',
            ],
            'system' => [
                'en' => '220 Solar Panels + Deye 125 kW On-Grid Inverter + Zero Export Controller',
                'ar' => '220 لوح شمسي + إنفرتر Deye 125 kW + نظام تحكم Zero Export',
            ],
            'solution' => [
                'en' => 'Commercial agricultural daytime load offset (On-Grid / Zero Export)',
                'ar' => 'تغطية الأحمال الزراعية والتجارية النهارية بنظام متصل بالشبكة',
            ],
            'standards' => [
                'en' => 'EtihadWE / IEC Grid-Tied & Zero-Export Standards',
                'ar' => 'معايير الاتحاد للماء والكهرباء و IEC للأنظمة المتصلة بالشبكة',
            ],
            'cover' => '/uploads/projects/agro-group-plant-nursery/01-rooftop-mountains-cover.jpeg',
            'gallery' => [
                '/uploads/projects/agro-group-plant-nursery/01-rooftop-mountains-cover.jpeg',
                '/uploads/projects/agro-group-plant-nursery/02-canopy-solar-rows.jpeg',
                '/uploads/projects/agro-group-plant-nursery/03-nursery-rooftop-array.jpeg',
                '/uploads/projects/agro-group-plant-nursery/04-syrian-solution-structure.jpeg',
                '/uploads/projects/agro-group-plant-nursery/05-reservoir-solar-canopy.jpeg',
                '/uploads/projects/agro-group-plant-nursery/06-deye-125kw-inverter.jpeg',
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

        $project = Project::query()->where('slug', 'agro-group-plant-nursery-125kw-solar')->first();
        if ($project) {
            MediaItem::query()->where('project_id', $project->id)->delete();
            $project->delete();
        }
    }
};
