@extends('layouts.admin')

@section('title', 'Overview')
@section('header', 'Dashboard Overview')

@section('header-actions')
    <a href="{{ route('admin.projects.create') }}"
       class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition">
        + New Project
    </a>
@endsection

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Total Projects</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalProjects }}</div>
            <div class="text-xs text-emerald-600 mt-1">{{ $featuredProjects }} featured on home</div>
        </div>
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Total Page Views</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalViews) }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ number_format($uniqueVisitors) }} unique visitors</div>
        </div>
        <a href="{{ route('admin.enquiries.index', ['tab' => 'whatsapp']) }}" class="bg-white shadow-sm border border-emerald-200 hover:border-emerald-400 rounded-xl p-5 transition block">
            <div class="flex items-center justify-between">
                <div class="text-xs font-medium text-emerald-700">WhatsApp Leads (ضغطات واتساب)</div>
                <span class="w-6 h-6 rounded-full bg-emerald-500/15 text-emerald-600 flex items-center justify-center text-xs font-bold">W</span>
            </div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($whatsappClicks) }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ number_format($whatsappUnique) }} unique clickers &rarr;</div>
        </a>
        <a href="{{ route('admin.enquiries.index') }}" class="bg-white shadow-sm border border-slate-200 hover:border-slate-300 rounded-xl p-5 transition block">
            <div class="text-xs text-slate-500">Form Enquiries</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalEnquiries }}</div>
            <div class="text-xs text-amber-600 mt-1">{{ $newEnquiries }} unread</div>
        </a>
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="text-xs text-slate-500">Media Library</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $totalMedia }}</div>
            <div class="text-xs text-slate-500 mt-1">Images &amp; Videos</div>
        </div>
    </div>

    <!-- Speed & Asset Optimization Strip -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Site Speed &amp; Compression (تسريع الموقع وضغط الملفات)</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Images: <strong class="text-slate-800">{{ $optimizerStatus['images_count'] }}</strong> ({{ $optimizerStatus['images_mb'] }} MB)
                    &bull; Minified CSS: <strong class="text-slate-800">{{ $optimizerStatus['css_kb'] }} KB</strong>
                    &bull; Minified JS: <strong class="text-slate-800">{{ $optimizerStatus['js_kb'] }} KB</strong>
                    &bull; Version: <code class="text-[11px] px-1.5 py-0.5 rounded bg-slate-100">{{ $optimizerStatus['assets_version'] }}</code>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('admin.optimize.images') }}" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').textContent='Compressing...';">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs transition">
                        Compress Uploaded Images (ضغط الصور)
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.optimize.assets') }}" onsubmit="this.querySelector('button').disabled=true; this.querySelector('button').textContent='Minifying...';">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs transition">
                        Compress Styles &amp; JS (ضغط الستايل)
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.optimize.cache') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                        Clear Cache
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Integrations Status Strip -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3 text-xs">
            <span class="text-slate-500 font-medium">Tracking Integrations:</span>
            <span class="px-2.5 py-1 rounded-full border {{ $integrationsStatus['ga4'] ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-700' : 'bg-slate-100 border-slate-300 text-slate-500' }}">
                Google Analytics 4: {{ $integrationsStatus['ga4'] ? 'Connected' : 'Not set' }}
            </span>
            <span class="px-2.5 py-1 rounded-full border {{ $integrationsStatus['gtm'] ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-700' : 'bg-slate-100 border-slate-300 text-slate-500' }}">
                Google Tag Manager: {{ $integrationsStatus['gtm'] ? 'Connected' : 'Not set' }}
            </span>
            <span class="px-2.5 py-1 rounded-full border {{ $integrationsStatus['meta_pixel'] ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-700' : 'bg-slate-100 border-slate-300 text-slate-500' }}">
                Meta Pixel: {{ $integrationsStatus['meta_pixel'] ? 'Connected' : 'Not set' }}
            </span>
            <span class="px-2.5 py-1 rounded-full border {{ $integrationsStatus['meta_capi'] ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-700' : 'bg-slate-100 border-slate-300 text-slate-500' }}">
                Meta CAPI: {{ $integrationsStatus['meta_capi'] ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <a href="{{ route('admin.integrations.index') }}" class="text-xs text-emerald-600 hover:underline">Configure &rarr;</a>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Traffic Overview (Last 14 Days)</h2>
                <a href="{{ route('admin.analytics.index') }}" class="text-xs text-emerald-600 hover:underline">Full Analytics &rarr;</a>
            </div>
            <canvas id="trafficChart" height="110"></canvas>
        </div>

        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <h2 class="text-sm font-semibold text-slate-900 mb-4">Devices</h2>
            <canvas id="deviceChart" height="190"></canvas>
        </div>
    </div>

    <!-- Bottom Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Top Viewed Projects</h2>
                <a href="{{ route('admin.projects.index') }}" class="text-xs text-emerald-600 hover:underline">All Projects &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($topProjects as $project)
                    <div class="flex items-center justify-between py-2 border-b border-slate-200 last:border-0">
                        <div>
                            <div class="text-sm font-medium text-slate-900">{{ $project->title['en'] ?? $project->slug }}</div>
                            <div class="text-xs text-slate-500">{{ ucfirst($project->category) }} &bull; {{ $project->city['en'] ?? '' }}</div>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $project->views_count }} views</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No projects yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Recent Enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs text-emerald-600 hover:underline">Inbox &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentEnquiries as $enquiry)
                    <div class="flex items-center justify-between py-2 border-b border-slate-200 last:border-0">
                        <div>
                            <div class="text-sm font-medium text-slate-900">{{ $enquiry->name }}</div>
                            <div class="text-xs text-slate-500">{{ $enquiry->phone ?: $enquiry->email }} &bull; {{ ucfirst($enquiry->service ?? 'general') }}</div>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $enquiry->status === 'new' ? 'bg-amber-500/20 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ ucfirst($enquiry->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No enquiries yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white shadow-sm border border-emerald-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-slate-900">Recent WhatsApp Leads (ضغطات الواتساب)</h2>
                <a href="{{ route('admin.enquiries.index', ['tab' => 'whatsapp']) }}" class="text-xs text-emerald-600 hover:underline">All Clicks &rarr;</a>
            </div>
            <div class="space-y-3">
                @forelse($recentWhatsappLeads as $wa)
                    @php
                        $pTitle = $wa->project ? ($wa->project->title['en'] ?? $wa->project->slug) : null;
                        $srcLabel = $wa->utm_source
                            ? ($wa->utm_source . ($wa->utm_campaign ? ' / ' . $wa->utm_campaign : ''))
                            : ($wa->referrer ? (parse_url($wa->referrer, PHP_URL_HOST) ?: 'Referral') : 'Direct');
                    @endphp
                    <div class="flex items-start justify-between gap-2 py-2 border-b border-slate-200 last:border-0">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-900 truncate">
                                {{ $pTitle ?: ($wa->path === '/' ? 'Home Page (/)' : $wa->path) }}
                            </div>
                            <div class="text-[11px] text-slate-500 truncate mt-0.5">
                                {{ ucfirst($wa->device_type ?? 'device') }} ({{ $wa->os ?? '-' }}) &bull; <span class="text-emerald-700 font-medium">{{ $srcLabel }}</span>
                            </div>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                            {{ $wa->created_at?->diffForHumans(null, true) ?? 'now' }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">No WhatsApp clicks recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('trafficChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Page Views',
                    data: @json($chartViews),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.12)',
                    fill: true,
                    tension: 0.35
                },
                {
                    label: 'Unique Visitors',
                    data: @json($chartVisitors),
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.08)',
                    fill: true,
                    tension: 0.35
                }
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

    const deviceData = @json($devices);
    new Chart(document.getElementById('deviceChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(deviceData).length ? Object.keys(deviceData) : ['No Data'],
            datasets: [{
                data: Object.keys(deviceData).length ? Object.values(deviceData) : [1],
                backgroundColor: ['#10b981', '#38bdf8', '#f59e0b', '#64748b'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { color: '#475569' } } }
        }
    });
</script>
@endpush

