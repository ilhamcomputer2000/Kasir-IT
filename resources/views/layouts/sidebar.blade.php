@php
    $user = auth()->user();
    $isSuperUser = $user->hasRole('super_user');
    $isSuperAdmin = $user->hasRole('super_admin');
    $isUser = $user->hasRole('user');
@endphp

<div x-cloak x-show="openSidebar" x-transition.opacity class="fixed inset-0 bg-black/40 z-40 md:hidden" @click="openSidebar = false"></div>

<aside x-cloak class="fixed top-0 inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-slate-100 h-screen md:fixed md:inset-y-0 md:left-0 md:translate-x-0 md:h-screen md:overflow-y-auto flex-col shadow-2xl transform transition-all duration-300 relative overflow-visible"
       :class="[
            miniSidebar ? 'md:w-20' : 'md:w-72',
            openSidebar
                ? 'flex translate-x-0 pointer-events-auto'
                : 'hidden -translate-x-full pointer-events-none md:flex md:pointer-events-auto md:translate-x-0'
        ]"
       @click.outside="if (openSidebar) openSidebar = false">
    <button type="button"
            class="hidden md:flex absolute top-2 h-8 w-8 items-center justify-center rounded-lg bg-slate-800/95 text-slate-200 border border-slate-700 shadow hover:bg-slate-700 transition-all duration-300 z-10"
            :class="miniSidebar ? 'left-1/2 -translate-x-1/2' : 'right-3'"
            @click="toggleMiniSidebar()"
            :title="miniSidebar ? 'Expand Sidebar' : 'Collapse Sidebar'">
        <svg x-show="!miniSidebar" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        <svg x-show="miniSidebar" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <div class="px-5 py-4 border-b border-slate-800/80" :class="miniSidebar ? 'px-2 py-3' : ''">
        <div class="flex items-center justify-between" :class="miniSidebar ? 'justify-center' : ''">
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold tracking-wide block truncate" x-show="!miniSidebar" x-transition>
                Kasir IT Service
            </a>
            <span x-show="miniSidebar" class="hidden">KS</span>
            <button class="md:hidden p-1 rounded bg-slate-800 text-slate-300" @click="openSidebar = false">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="mt-3 p-3 rounded-lg bg-slate-800/70 border border-slate-700/60" x-show="!miniSidebar" x-transition>
            <p class="text-xs text-slate-400">Login sebagai</p>
            <p class="text-sm font-medium mt-1">{{ $user->name }}</p>
            <p class="text-[11px] tracking-wider text-cyan-300 mt-1">{{ strtoupper($user->getRoleNames()->first() ?? '-') }}</p>
        </div>
    </div>

    <div class="flex-1 px-3 py-4 space-y-1 mt-2">
        <a href="{{ route('dashboard') }}"
           class="group flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('dashboard') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
           :class="miniSidebar ? 'justify-center' : ''"
           :title="miniSidebar ? 'Dashboard' : ''">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-cyan-300' : 'text-slate-400 group-hover:text-slate-200' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 4l9 5.75V20a1 1 0 01-1 1h-5.5a.5.5 0 01-.5-.5V14h-4v6.5a.5.5 0 01-.5.5H4a1 1 0 01-1-1V9.75z" />
            </svg>
            <span x-show="!miniSidebar" x-transition>Dashboard</span>
        </a>

        <a href="{{ route('sales.index') }}"
           class="group flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('sales.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
           :class="miniSidebar ? 'justify-center' : ''"
           :title="miniSidebar ? 'Penjualan' : ''">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ request()->routeIs('sales.*') ? 'text-cyan-300' : 'text-slate-400 group-hover:text-slate-200' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M6 11h12M8 15h8M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
            </svg>
            <span x-show="!miniSidebar" x-transition>Penjualan</span>
        </a>

        @if($isSuperUser)
            <p class="px-3 pt-4 pb-1 text-[11px] tracking-wider text-slate-500" x-show="!miniSidebar">SUPER USER MENU</p>
            <a href="{{ route('customers.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('customers.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Master Pelanggan' : ''">
                <span x-show="!miniSidebar">Master Pelanggan</span>
                <span x-show="miniSidebar">MP</span>
            </a>
            <a href="{{ route('service-items.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('service-items.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Master Layanan' : ''">
                <span x-show="!miniSidebar">Master Layanan</span>
                <span x-show="miniSidebar">ML</span>
            </a>
            <a href="{{ route('reports.sales') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('reports.sales') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Laporan Penjualan' : ''">
                <span x-show="!miniSidebar">Laporan Penjualan</span>
                <span x-show="miniSidebar">LP</span>
            </a>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('profile.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Pengaturan Akun' : ''">
                <span x-show="!miniSidebar">Pengaturan Akun</span>
                <span x-show="miniSidebar">PA</span>
            </a>
        @elseif($isSuperAdmin)
            <p class="px-3 pt-4 pb-1 text-[11px] tracking-wider text-slate-500" x-show="!miniSidebar">SUPER ADMIN MENU</p>
            <a href="{{ route('customers.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('customers.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Data Pelanggan' : ''">
                <span x-show="!miniSidebar">Data Pelanggan</span>
                <span x-show="miniSidebar">DP</span>
            </a>
            <a href="{{ route('service-items.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('service-items.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Data Layanan' : ''">
                <span x-show="!miniSidebar">Data Layanan</span>
                <span x-show="miniSidebar">DL</span>
            </a>
            <a href="{{ route('reports.sales') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('reports.sales') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Laporan Penjualan' : ''">
                <span x-show="!miniSidebar">Laporan Penjualan</span>
                <span x-show="miniSidebar">LP</span>
            </a>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('profile.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Profil Saya' : ''">
                <span x-show="!miniSidebar">Profil Saya</span>
                <span x-show="miniSidebar">PS</span>
            </a>
        @elseif($isUser)
            <p class="px-3 pt-4 pb-1 text-[11px] tracking-wider text-slate-500" x-show="!miniSidebar">USER MENU</p>
            <a href="{{ route('profile.edit') }}"
               class="block px-3 py-2.5 rounded-lg text-sm transition {{ request()->routeIs('profile.*') ? 'bg-cyan-500/20 text-cyan-200 border border-cyan-400/30' : 'text-slate-300 hover:bg-slate-800/80' }}"
               :class="miniSidebar ? 'text-center' : ''"
               :title="miniSidebar ? 'Profil Saya' : ''">
                <span x-show="!miniSidebar">Profil Saya</span>
                <span x-show="miniSidebar">PS</span>
            </a>
        @endif
    </div>

    <div class="px-3 py-3 border-t border-slate-800/80 mt-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs bg-rose-600 hover:bg-rose-700 text-white transition shadow-lg shadow-rose-900/30">
                <span x-show="!miniSidebar">Logout</span>
                <span x-show="miniSidebar">⎋</span>
            </button>
        </form>
    </div>
</aside>
