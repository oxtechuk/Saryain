@extends('layouts.admin')

@section('title', 'Traffic Analytics')
@section('header', 'Traffic & Conversion Analytics')

@section('header-actions')
    <div class="flex gap-1.5 text-xs">
        @foreach([7, 14, 30, 90] as $d)
            <a href="{{ route('admin.analytics.index', ['days' => $d]) }}"
               class="px-3 py-1.5 rounded-lg {{ $days === $d ? 'bg-emerald-600 text-white font-semibold' : 'bg-slate-100 text-slate-700' }}">
                {{ $d }}d
            </a>
        @endforeach
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Page Views ({{ $days }}d)</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($summary['pageviews']) }}</div>
        </div>
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Unique Visitors</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($summary['unique_visitors']) }}</div>
        </div>
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Sessions</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($summary['sessions']) }}</div>
        </div>
        <a href="{{ route('admin.enquiries.index', ['tab' => 'whatsapp']) }}" class="bg-white shadow-sm border border-emerald-200 hover:border-emerald-400 rounded-xl p-5 transition block">
            <div class="text-xs font-medium text-emerald-700">WhatsApp Clicks ({{ $days }}d)</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($summary['whatsapp_clicks']) }}</div>
        </a>
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Total Conversions (Forms + WA)</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($summary['conversions']) }}</div>
        </div>
    </div>

    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5 mb-6">
        <h2 class="text-sm font-semibold text-slate-900 mb-4">Daily Traffic Trend</h2>
        <canvas id="analyticsChart" height="95"></canvas>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <h2 class="text-sm font-semibold text-slate-900 mb-3">Top Pages</h2>
            <div class="space-y-2 text-xs">
                @forelse($topPages as $page)
                    <div class="flex justify-between py-1.5 border-b border-slate-200">
                        <span class="text-slate-700 truncate max-w-[200px]">{{ $page->path }}</span>
                        <span class="text-slate-500">{{ $page->hits }} ({{ $page->unique_hits }} uniq)</span>
                    </div>
                @empty
                    <p class="text-slate-500">No traffic data yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <h2 class="text-sm font-semibold text-slate-900 mb-3">Top Referrers &amp; UTM</h2>
            <div class="space-y-2 text-xs">
                @foreach($topReferrers as $ref)
                    <div class="flex justify-between py-1.5 border-b border-slate-200">
                        <span class="text-slate-700 truncate max-w-[220px]">{{ $ref->referrer }}</span>
                        <span class="text-slate-500">{{ $ref->hits }}</span>
                    </div>
                @endforeach
                @foreach($utmCampaigns as $utm)
                    <div class="flex justify-between py-1.5 border-b border-slate-200">
                        <span class="text-emerald-700 truncate">{{ $utm->utm_source }} / {{ $utm->utm_campaign ?? '-' }}</span>
                        <span class="text-slate-500">{{ $utm->hits }}</span>
                    </div>
                @endforeach
                @if($topReferrers->isEmpty() && $utmCampaigns->isEmpty())
                    <p class="text-slate-500">No referrer or UTM data yet.</p>
                @endif
            </div>
        </div>

        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <h2 class="text-sm font-semibold text-slate-900 mb-3">Devices &amp; Browsers</h2>
            <div class="space-y-2 text-xs mb-4">
                @foreach($devices as $device => $count)
                    <div class="flex justify-between py-1 border-b border-slate-200">
                        <span class="text-slate-700">{{ ucfirst($device) }}</span>
                        <span class="text-slate-500">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
            <h3 class="text-xs font-semibold text-slate-500 mb-2">Browsers</h3>
            <div class="space-y-2 text-xs">
                @foreach($browsers as $browser => $count)
                    <div class="flex justify-between py-1 border-b border-slate-200">
                        <span class="text-slate-700">{{ $browser }}</span>
                        <span class="text-slate-500">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('analyticsChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                { label: 'Page Views', data: @json($views), backgroundColor: 'rgba(16, 185, 129, 0.7)' },
                { label: 'Unique Visitors', data: @json($visitors), backgroundColor: 'rgba(56, 189, 248, 0.7)' }
            ]
        },
        options: {
            plugins: { legend: { labels: { color: '#475569' } } },
            scales: {
                x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(148,163,184,0.2)' } },
                y: { beginAtZero: true, ticks: { color: '#64748b' }, grid: { color: 'rgba(148,163,184,0.2)' } }
            }
        }
    });
</script>
@endpush

