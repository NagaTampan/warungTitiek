<!-- 
  Unified Premium Navigation System
  - Optimized for 1024px (lg) Breakpoint
  - Zero-Collide Architecture
-->

<!-- 1. DESKTOP INTERFACE (>= 1024px) -->
<div class="hidden lg:block">
    <nav class="bg-white/95 backdrop-blur-xl border-b border-gray-100/50 fixed top-0 left-0 right-0 z-[1000] h-20">
        <div class="max-w-[1440px] mx-auto h-full px-8 flex items-center justify-between">
            <!-- Brand -->
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/20">
                    <i data-lucide="layout-grid" class="text-white w-5 h-5"></i>
                </div>
                <div>
                    <span class="block text-lg font-black tracking-tighter leading-none uppercase italic">warung<span
                            class="text-primary italic">Titiek</span></span>
                    <span
                        class="block text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1 opacity-70">Operator
                        ID: #BD821</span>
                </div>
            </div>

            <!-- Main Menu (Desktop Center) -->
            <div class="flex items-center gap-2 bg-slate-50 p-1.5 rounded-2xl border border-slate-100">
                <x-nav-link-desktop href="{{ route('dashboard') }}" icon="home"
                    :active="request()->routeIs('dashboard')">Ringkasan</x-nav-link-desktop>
                <x-nav-link-desktop href="{{ route('kasir') }}" icon="shopping-cart"
                    :active="request()->routeIs('kasir')">Kasir POS</x-nav-link-desktop>
                <x-nav-link-desktop href="{{ route('dapur') }}" icon="chef-hat"
                    :active="request()->routeIs('dapur')">Dapur</x-nav-link-desktop>
                <x-nav-link-desktop href="{{ route('stok') }}" icon="package"
                    :active="request()->routeIs('stok')">Stok</x-nav-link-desktop>
                <x-nav-link-desktop href="{{ route('belanja') }}" icon="shopping-bag"
                    :active="request()->routeIs('belanja')">Belanja</x-nav-link-desktop>
                <x-nav-link-desktop href="{{ route('keuangan') }}" icon="wallet"
                    :active="request()->routeIs('keuangan')">Keuangan</x-nav-link-desktop>
            </div>

            <!-- Profile/Actions -->
            <div class="flex items-center gap-4">
                <div class="hidden xl:flex flex-col items-end mr-2">
                    <span
                        class="text-[10px] font-black uppercase text-gray-900 tracking-tighter">{{ Auth::user()->name }}</span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Admin</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="w-10 h-10 bg-slate-100 hover:bg-red-50 hover:text-red-500 rounded-xl flex items-center justify-center transition-all duration-300">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>
</div>

<!-- 2. MOBILE INTERFACE (< 1024px) -->
<div class="lg:hidden">
    <!-- Overlay Background for visibility -->
    <!-- Classic Bottom Navigation Bar -->
    <nav
        class="fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-md border-t border-gray-100 px-4 py-3 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(0,0,0,0.05)] z-[1000]">
        <div class="max-w-lg mx-auto flex items-center justify-between">

            <!-- Beranda -->
            <a href="{{ route('dashboard') }}"
                class="flex flex-col items-center justify-center transition-all duration-300 relative {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">
                <div
                    class="p-1.5 rounded-xl transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary/10' : 'bg-transparent' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"
                        stroke-width="{{ request()->routeIs('dashboard') ? 2.5 : 2 }}"></i>
                </div>
                <span
                    class="text-[9px] mt-1 font-black uppercase tracking-tighter transition-opacity {{ request()->routeIs('dashboard') ? 'opacity-100' : 'opacity-70' }}">
                    Beranda
                </span>
            </a>

            <!-- Dapur -->
            <a href="{{ route('dapur') }}"
                class="flex flex-col items-center justify-center transition-all duration-300 relative {{ request()->routeIs('dapur') ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">
                <div
                    class="p-1.5 rounded-xl transition-colors {{ request()->routeIs('dapur') ? 'bg-primary/10' : 'bg-transparent' }}">
                    <i data-lucide="chef-hat" class="w-5 h-5"
                        stroke-width="{{ request()->routeIs('dapur') ? 2.5 : 2 }}"></i>
                </div>
                <span
                    class="text-[9px] mt-1 font-black uppercase tracking-tighter transition-opacity {{ request()->routeIs('dapur') ? 'opacity-100' : 'opacity-70' }}">
                    Dapur
                </span>
            </a>

            <!-- Kasir (Moved from FAB to normal) -->
            <a href="{{ route('kasir') }}"
                class="flex flex-col items-center justify-center transition-all duration-300 relative {{ request()->routeIs('kasir') ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">
                <div
                    class="p-1.5 rounded-xl transition-colors {{ request()->routeIs('kasir') ? 'bg-primary/10' : 'bg-transparent' }}">
                    <i data-lucide="shopping-cart" class="w-5 h-5"
                        stroke-width="{{ request()->routeIs('kasir') ? 2.5 : 2 }}"></i>
                </div>
                <span
                    class="text-[9px] mt-1 font-black uppercase tracking-tighter transition-opacity {{ request()->routeIs('kasir') ? 'opacity-100' : 'opacity-70' }}">
                    Kasir
                </span>
            </a>

            <!-- Stok -->
            <a href="{{ route('stok') }}"
                class="flex flex-col items-center justify-center transition-all duration-300 relative {{ request()->routeIs('stok') ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">
                <div
                    class="p-1.5 rounded-xl transition-colors {{ request()->routeIs('stok') ? 'bg-primary/10' : 'bg-transparent' }}">
                    <i data-lucide="package" class="w-5 h-5"
                        stroke-width="{{ request()->routeIs('stok') ? 2.5 : 2 }}"></i>
                </div>
                <span
                    class="text-[9px] mt-1 font-black uppercase tracking-tighter transition-opacity {{ request()->routeIs('stok') ? 'opacity-100' : 'opacity-70' }}">
                    Stok
                </span>
            </a>

            <!-- Keuangan (New 5th Position) -->
            <a href="{{ route('keuangan') }}"
                class="flex flex-col items-center justify-center transition-all duration-300 relative {{ request()->routeIs('keuangan') ? 'text-primary' : 'text-slate-400 hover:text-slate-600' }}">
                <div
                    class="p-1.5 rounded-xl transition-colors {{ request()->routeIs('keuangan') ? 'bg-primary/10' : 'bg-transparent' }}">
                    <i data-lucide="wallet" class="w-5 h-5"
                        stroke-width="{{ request()->routeIs('keuangan') ? 2.5 : 2 }}"></i>
                </div>
                <span
                    class="text-[9px] mt-1 font-black uppercase tracking-tighter transition-opacity {{ request()->routeIs('keuangan') ? 'opacity-100' : 'opacity-70' }}">
                    Keuangan
                </span>
            </a>

        </div>
    </nav>

</div>