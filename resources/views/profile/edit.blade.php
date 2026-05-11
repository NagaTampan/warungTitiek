<x-warung-layout>
    <x-slot name="title">Profil Saya</x-slot>

    {{-- TOP HEADER --}}
    <div class="bg-white/80 backdrop-blur-md sticky top-0 lg:top-20 z-30 px-5 py-4 -mx-5 -mt-10 mb-6 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 rounded-full flex items-center justify-center transition-colors">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path d="M15 19l-7-7 7-7" stroke="#0f172a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <h1 class="font-display text-xl font-black text-slate-900 leading-tight">Pengaturan Akun</h1>
        </div>
    </div>

    <div class="px-4 pb-24 space-y-6">
        
        {{-- Profile Information Form --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Update Password Form --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>

        {{-- Logout Section Minimalist --}}
        <div class="bg-white rounded-2xl border border-red-100 p-5 shadow-sm flex flex-col items-center text-center">
            <div class="w-12 h-12 bg-red-50 rounded-full flex items-center justify-center text-red-500 mb-3">
                <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 mb-1">Keluar dari Akun</h3>
            <p class="text-xs text-slate-500 mb-4">Pastikan data Anda sudah tersimpan</p>
            
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full py-3 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl font-bold transition-colors">
                    Keluar Sekarang
                </button>
            </form>
        </div>

        {{-- Delete Account --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm opacity-75 hover:opacity-100 transition-opacity">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</x-warung-layout>
