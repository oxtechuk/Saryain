<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\MediaItem;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\TrafficEvent;
use App\Services\PerformanceOptimizer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $days = 14;
        $startDate = Carbon::now()->subDays($days - 1)->startOfDay();

        $totalProjects = Project::count();
        $featuredProjects = Project::where('featured', true)->count();
        $totalViews = TrafficEvent::whereIn('event_type', ['pageview', 'project_view'])->count();
        $uniqueVisitors = TrafficEvent::distinct('visitor_hash')->count('visitor_hash');
        $newEnquiries = Enquiry::where('status', 'new')->count();
        $totalEnquiries = Enquiry::count();
        $totalMedia = MediaItem::count();
        $whatsappClicks = TrafficEvent::where('event_type', 'whatsapp_click')->count();
        $whatsappUnique = TrafficEvent::where('event_type', 'whatsapp_click')->distinct('visitor_hash')->count('visitor_hash');

        // Daily pageviews & unique visitors for Chart.js
        $rawDaily = TrafficEvent::query()
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('COUNT(*) as views'),
                DB::raw('COUNT(DISTINCT visitor_hash) as visitors')
            )
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $chartLabels = [];
        $chartViews = [];
        $chartVisitors = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $chartLabels[] = Carbon::parse($date)->format('M d');
            $chartViews[] = (int) ($rawDaily[$date]->views ?? 0);
            $chartVisitors[] = (int) ($rawDaily[$date]->visitors ?? 0);
        }

        $devices = TrafficEvent::query()
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->pluck('total', 'device_type')
            ->toArray();

        $topProjects = Project::query()
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        $recentEnquiries = Enquiry::query()
            ->latest()
            ->limit(5)
            ->get();

        $recentWhatsappLeads = TrafficEvent::query()
            ->with('project:id,slug,title')
            ->where('event_type', 'whatsapp_click')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $integrationsStatus = [
            'ga4' => ! empty(SiteSetting::getValue('google_ga4_id')),
            'gtm' => ! empty(SiteSetting::getValue('google_gtm_id')),
            'meta_pixel' => ! empty(SiteSetting::getValue('meta_pixel_id')),
            'meta_capi' => ! empty(SiteSetting::getValue('meta_capi_token')),
        ];

        $optimizerStatus = app(PerformanceOptimizer::class)->getStatus();

        return view('admin.dashboard', compact(
            'totalProjects',
            'featuredProjects',
            'totalViews',
            'uniqueVisitors',
            'newEnquiries',
            'totalEnquiries',
            'totalMedia',
            'chartLabels',
            'chartViews',
            'chartVisitors',
            'devices',
            'topProjects',
            'recentEnquiries',
            'recentWhatsappLeads',
            'whatsappClicks',
            'whatsappUnique',
            'integrationsStatus',
            'optimizerStatus'
        ));
    }
}
