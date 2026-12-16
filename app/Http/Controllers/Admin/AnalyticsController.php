<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TrafficEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $days = in_array((int) $request->input('days', 30), [7, 14, 30, 90], true)
            ? (int) $request->input('days', 30)
            : 30;

        $startDate = Carbon::now()->subDays($days - 1)->startOfDay();

        $baseQuery = TrafficEvent::query()->where('created_at', '>=', $startDate);

        $summary = [
            'pageviews' => (clone $baseQuery)->whereIn('event_type', ['pageview', 'project_view'])->count(),
            'unique_visitors' => (clone $baseQuery)->distinct('visitor_hash')->count('visitor_hash'),
            'sessions' => (clone $baseQuery)->distinct('session_id')->count('session_id'),
            'conversions' => (clone $baseQuery)->whereIn('event_type', ['enquiry', 'whatsapp_click'])->count(),
            'whatsapp_clicks' => (clone $baseQuery)->where('event_type', 'whatsapp_click')->count(),
            'form_enquiries' => (clone $baseQuery)->where('event_type', 'enquiry')->count(),
        ];

        $rawDaily = (clone $baseQuery)
            ->select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('COUNT(*) as views'),
                DB::raw('COUNT(DISTINCT visitor_hash) as visitors')
            )
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $labels = [];
        $views = [];
        $visitors = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('M d');
            $views[] = (int) ($rawDaily[$date]->views ?? 0);
            $visitors[] = (int) ($rawDaily[$date]->visitors ?? 0);
        }

        $topPages = (clone $baseQuery)
            ->select('path', DB::raw('COUNT(*) as hits'), DB::raw('COUNT(DISTINCT visitor_hash) as unique_hits'))
            ->groupBy('path')
            ->orderByDesc('hits')
            ->limit(10)
            ->get();

        $topReferrers = (clone $baseQuery)
            ->whereNotNull('referrer')
            ->where('referrer', '!=', '')
            ->select('referrer', DB::raw('COUNT(*) as hits'))
            ->groupBy('referrer')
            ->orderByDesc('hits')
            ->limit(8)
            ->get();

        $utmCampaigns = (clone $baseQuery)
            ->whereNotNull('utm_source')
            ->select('utm_source', 'utm_medium', 'utm_campaign', DB::raw('COUNT(*) as hits'))
            ->groupBy('utm_source', 'utm_medium', 'utm_campaign')
            ->orderByDesc('hits')
            ->limit(8)
            ->get();

        $devices = (clone $baseQuery)
            ->select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->pluck('total', 'device_type')
            ->toArray();

        $browsers = (clone $baseQuery)
            ->whereNotNull('browser')
            ->select('browser', DB::raw('COUNT(*) as total'))
            ->groupBy('browser')
            ->orderByDesc('total')
            ->pluck('total', 'browser')
            ->toArray();

        $topProjects = Project::query()->orderByDesc('views_count')->limit(8)->get();

        return view('admin.analytics.index', compact(
            'days',
            'summary',
            'labels',
            'views',
            'visitors',
            'topPages',
            'topReferrers',
            'utmCampaigns',
            'devices',
            'browsers',
            'topProjects'
        ));
    }
}
