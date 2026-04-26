<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Kasir IT Service') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    @php
        $preferredLogo = public_path('images/logo-itechsol.png');
        $logoCandidates = glob(public_path('images/*.{png,jpg,jpeg,webp,svg}'), GLOB_BRACE) ?: [];
        $logoFile = file_exists($preferredLogo) ? basename($preferredLogo) : (!empty($logoCandidates) ? basename($logoCandidates[0]) : null);
    @endphp

    <div class="relative min-h-screen overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-800 to-cyan-900"></div>
        <div class="absolute -top-24 -left-20 h-72 w-72 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="absolute -bottom-20 -right-20 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl"></div>

        <div class="relative z-10 mx-auto flex min-h-screen max-w-6xl items-center px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid w-full items-center gap-8 lg:grid-cols-2 lg:gap-12">
                <div class="hidden lg:flex flex-col justify-center text-white">
                    <p class="mb-3 inline-flex w-fit rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-widest">
                        Kasir IT Service & Maintenance
                    </p>
                    <h1 class="text-4xl font-extrabold leading-tight">Sistem kasir modern untuk operasional harian i-TechSol.</h1>
                    <p class="mt-4 max-w-lg text-slate-200">Kelola penjualan, pelanggan, invoice, dan laporan dalam satu dashboard dengan akses berbasis role.</p>
                </div>

                <div class="w-full max-w-xl lg:max-w-md lg:justify-self-end mx-auto">
                    <div class="rounded-2xl border border-white/20 bg-white/95 p-6 shadow-2xl backdrop-blur sm:p-8">
                        <div class="mb-6 text-center">
                            @if($logoFile)
                                <img src="{{ asset('images/' . $logoFile) }}" alt="Logo i-TechSol" class="mx-auto mb-4 h-16 w-auto object-contain">
                            @endif
                            <h2 class="text-2xl font-bold text-slate-900">Welcome Back</h2>
                            <p class="mt-1 text-sm text-slate-500">Masuk untuk melanjutkan ke dashboard kasir.</p>
                        </div>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" required autocomplete="current-password"
                                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 pr-12 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                    <button id="togglePassword" type="button" class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-500 hover:text-slate-700">
                                        Show
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-between">
                                <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <span>Remember me</span>
                                </label>
                                @if (Route::has('password.request'))
                                    <a class="text-sm font-medium text-indigo-600 hover:text-indigo-500" href="{{ route('password.request') }}">
                                        Forgot password?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                                Log In
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            if (!passwordInput || !togglePassword) return;

            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                togglePassword.textContent = isPassword ? 'Hide' : 'Show';
            });
        })();
    </script>
</body>
</html>
