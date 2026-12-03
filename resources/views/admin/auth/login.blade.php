<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $__fav = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('favicon_url'));
        $__rawDashLogo = \App\Models\SiteSetting::getValue('dashboard_logo');
        $__rawSiteLogo = \App\Models\SiteSetting::getValue('logo_url');
        $__clientLogo = \App\Models\Project::resolveMediaUrl($__rawDashLogo)
            ?: \App\Models\Project::resolveMediaUrl($__rawSiteLogo)
            ?: asset('assets/img/logo.svg');
        $__isFullLogo = (! empty($__rawDashLogo) || ! empty($__rawSiteLogo))
            && (\App\Models\SiteSetting::getValue('logo_full_width', '1') !== '0');
        $__brandName = \App\Models\SiteSetting::getValue('site_name', 'Syrian Solution');
        $__dBg = \App\Models\Project::resolveMediaUrl(\App\Models\SiteSetting::getValue('dashboard_bg'));
    @endphp
    <title>{{ $__brandName }} — Admin Login</title>
    @if($__fav)<link rel="icon" href="{{ $__fav }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen {{ $__dBg ? 'bg-slate-900' : 'bg-gradient-to-br from-slate-100 via-slate-50 to-emerald-50/50' }} text-slate-900 flex items-center justify-center p-4 antialiased"
      @if($__dBg) style="background-image: url('{{ $__dBg }}'); background-size: cover; background-position: center; background-repeat: no-repeat;" @endif>
    <div class="w-full max-w-md">
        <div class="bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-2xl p-8 sm:p-9 shadow-xl shadow-slate-200/60">
            <div class="flex flex-col items-center text-center mb-8">
                @if($__isFullLogo)
                    <div class="mb-3 px-5 py-3 rounded-xl bg-[#161e34] shadow-sm flex items-center justify-center">
                        <img src="{{ $__clientLogo }}" alt="{{ $__brandName }}" class="max-h-14 max-w-[240px] w-auto object-contain">
                    </div>
                @else
                    <div class="w-16 h-16 rounded-2xl bg-[#161e34] border border-slate-700/60 p-2.5 flex items-center justify-center shadow-sm mb-4">
                        <img src="{{ $__clientLogo }}" alt="{{ $__brandName }}" class="w-full h-full object-contain">
                    </div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-900">{{ $__brandName }}</h1>
                @endif
            </div>

        @if($errors->any())
            <div class="mb-4 px-4 py-2.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       placeholder="name@company.com"
                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50/80 border border-slate-300 text-slate-900 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-slate-50/80 border border-slate-300 text-slate-900 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:bg-white transition">
                    <button type="button" onclick="togglePassword()" aria-label="Toggle password visibility"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" class="rounded bg-white border-slate-300 text-emerald-600 focus:ring-emerald-500/30">
                Keep me signed in
            </label>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition cursor-pointer">
                Sign In
            </button>
        </form>
        </div>

        <p class="text-center text-[11px] text-slate-400 mt-5">
            &copy; {{ date('Y') }} {{ $__brandName }}. All rights reserved.
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
