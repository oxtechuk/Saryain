<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — SiteKit</title>
    @php
        $__fav = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('favicon_url'));
        $__clientLogo = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('dashboard_logo'))
            ?: \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('logo_url'))
            ?: asset('assets/img/logo.svg');
        $__brandName = \App\Models\SiteSetting::getValue('site_name', 'Syrian Solution');
        $__dBg = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('dashboard_bg'));
    @endphp
    @if($__fav)<link rel="icon" href="{{ $__fav }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-4" @if($__dBg) style="background-image: linear-gradient(rgba(248,250,252,0.82), rgba(248,250,252,0.92)), url('{{ $__dBg }}'); background-size: cover; background-position: center;" @endif>
    <div class="w-full max-w-md bg-white/95 backdrop-blur border border-slate-200 rounded-2xl p-8 shadow-xl">
        <div class="flex items-center gap-3 mb-6">
            <img src="{{ $__clientLogo }}" alt="{{ $__brandName }}" class="w-11 h-11 rounded-xl object-contain bg-slate-50 p-1 border border-slate-200">
            <div>
                <h1 class="text-xl font-bold text-slate-900">{{ $__brandName }}</h1>
                <p class="text-xs text-slate-500">Portfolio, Media, Analytics &amp; SEO</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-4 px-4 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email', 'admin@sitekit.local') }}" required autofocus
                       class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-slate-900 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" class="rounded bg-white border-slate-300 text-emerald-600">
                Keep me signed in
            </label>

            <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-slate-200 text-xs text-slate-500">
            Default admin: <code class="text-slate-700 font-medium">admin@sitekit.local</code> / <code class="text-slate-700 font-medium">password</code>
        </div>
    </div>
</body>
</html>
