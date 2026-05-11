<section class="space-y-6">
    <header class="mb-4">
        <h2 class="text-xl font-black text-red-600">Hapus Akun</h2>
        <p class="mt-1 text-sm text-slate-500">
            Tindakan ini tidak dapat dibatalkan. Semua data warung dan riwayat transaksi akan dihapus secara permanen.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="w-full py-3 bg-white border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300 rounded-xl font-bold transition-colors shadow-sm"
    >
        Hapus Akun Saya
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-black text-slate-900 mb-2">
                Apakah Anda yakin?
            </h2>

            <p class="text-sm text-slate-500 mb-6">
                Masukkan password Anda untuk mengonfirmasi penghapusan akun. Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <div>
                <label for="password" class="sr-only">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full rounded-xl border-slate-200 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm mb-2"
                    placeholder="Masukkan Password"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mb-4" />
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="button" x-on:click="$dispatch('close')" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition-colors">
                    Batal
                </button>

                <button type="submit" class="flex-1 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </x-modal>
</section>
