<section>
    <header class="mb-6">
        <h2 class="text-xl font-black text-slate-900">Ubah Password</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan kombinasi yang unik dan aman.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-slate-700 mb-1">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-slate-700 mb-1">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-slate-700 mb-1">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                Simpan Password
                @if (session('status') === 'password-updated')
                    <svg x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)" width="18" height="18" fill="none" viewBox="0 0 24 24" class="text-green-400">
                        <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                @endif
            </button>
        </div>
    </form>
</section>
