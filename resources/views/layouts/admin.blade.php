<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiteKit Admin') — Portfolio &amp; Analytics Dashboard</title>
    @php
        $__fav = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('favicon_url'));
        $__clientLogo = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('dashboard_logo'))
            ?: \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('logo_url'))
            ?: asset('assets/img/logo.svg');
        $__brandName = \App\Models\SiteSetting::getValue('site_name', 'Syrian Solution');
        $__brandSub = \App\Models\SiteSetting::getValue('brand_sub', 'Admin Dashboard');
        $__dBg = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('dashboard_bg'));
    @endphp
    @if($__fav)<link rel="icon" href="{{ $__fav }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex" @if($__dBg) style="background-image: linear-gradient(rgba(248,250,252,0.90), rgba(248,250,252,0.94)), url('{{ $__dBg }}'); background-size: cover; background-attachment: fixed;" @endif>
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col shrink-0 shadow-sm">
        <div class="p-5 border-b border-slate-200 flex items-center gap-3">
            <img src="{{ $__clientLogo }}" alt="{{ $__brandName }}" class="w-10 h-10 rounded-xl object-contain bg-slate-50 p-1 border border-slate-200 shrink-0">
            <div class="min-w-0">
                <div class="font-bold text-slate-900 leading-tight truncate">{{ $__brandName }}</div>
                <div class="text-[11px] text-slate-500 truncate">{{ $__brandSub }}</div>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 text-sm">
            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Overview', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'admin.projects.index', 'match' => 'admin.projects.*', 'label' => 'Projects', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                    ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'label' => 'Services', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'label' => 'Media & Videos', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
                    ['route' => 'admin.enquiries.index', 'match' => 'admin.enquiries.*', 'label' => 'Enquiries', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['route' => 'admin.analytics.index', 'match' => 'admin.analytics.*', 'label' => 'Traffic Analytics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['route' => 'admin.integrations.index', 'match' => 'admin.integrations.*', 'label' => 'Settings, SEO & Meta', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
                ];
            @endphp

            @foreach($nav as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ $active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                    <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                    </svg>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-200 text-xs text-slate-500 space-y-2">
            <div class="flex items-center justify-between">
                <span>Live Website</span>
                <a href="{{ route('home') }}" target="_blank" class="text-sky-600 hover:underline font-medium">Open Site ↗</a>
            </div>
            <div class="flex items-center justify-between">
                <span>REST API</span>
                <a href="{{ url('/api/projects') }}" target="_blank" class="text-emerald-600 hover:underline font-medium">/api/projects ↗</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full mt-2 px-3 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium transition">
                    Sign out ({{ auth()->user()->name ?? 'Admin' }})
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white/85 backdrop-blur border-b border-slate-200 px-6 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
