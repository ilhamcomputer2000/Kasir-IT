<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased overflow-x-hidden">
        <div x-data="{
                openSidebar: false,
                miniSidebar: localStorage.getItem('miniSidebar') === 'true',
                toggleMiniSidebar() {
                    this.miniSidebar = !this.miniSidebar;
                    localStorage.setItem('miniSidebar', this.miniSidebar ? 'true' : 'false');
                }
            }"
            class="min-h-screen bg-gray-100 overflow-x-hidden flex">
            @include('layouts.sidebar')

            <div class="flex-1 min-w-0 w-full transition-all duration-300" :class="miniSidebar ? 'md:ml-20' : 'md:ml-72'">
                <div class="md:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
                    <button @click.stop="openSidebar = true" class="relative z-[60] inline-flex items-center justify-center p-2 rounded-md bg-slate-100 text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <p class="text-sm font-semibold text-slate-800">Kasir IT Service</p>
                    <div class="w-9"></div>
                </div>

                @isset($header)
                    <header class="bg-white shadow">
                        <div class="py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
