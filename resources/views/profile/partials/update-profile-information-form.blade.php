<section>
    <header class="mb-6">
        <h2 class="text-xl font-black text-slate-900">Data Profil</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui informasi akun dan warung Anda.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Profile Photo --}}
        <div class="flex items-center gap-4 p-4 border border-slate-100 rounded-2xl bg-slate-50/50">
            @if($user->profile_photo_path)
                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-sm">
            @else
                <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-white font-black text-xl shadow-sm border-2 border-white">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
            <div class="flex-1">
                <label for="profile_photo" class="block text-sm font-bold text-slate-700 mb-1 cursor-pointer">Ubah Foto</label>
                <input id="profile_photo" name="profile_photo" type="file" class="block w-full text-xs text-slate-500
                    file:mr-3 file:py-1.5 file:px-3
                    file:rounded-full file:border-0
                    file:text-xs file:font-bold
                    file:bg-blue-100 file:text-blue-700
                    hover:file:bg-blue-200 cursor-pointer transition-colors" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('profile_photo')" />
        </div>

        <div>
            <label for="name" class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" name="name" type="text" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="warung_name" class="block text-sm font-bold text-slate-700 mb-1">Nama Warung</label>
            <input id="warung_name" name="warung_name" type="text" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" value="{{ old('warung_name', $user->warung_name) }}" placeholder="Contoh: Warung Berkah" />
            <x-input-error class="mt-2" :messages="$errors->get('warung_name')" />
        </div>

        <div>
            <label for="bio" class="block text-sm font-bold text-slate-700 mb-1">Bio / Status</label>
            <textarea id="bio" name="bio" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" rows="3" placeholder="Tuliskan sedikit tentang warung Anda...">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-slate-700 mb-1">Email</label>
            <input id="email" name="email" type="email" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 p-3 bg-yellow-50 border border-yellow-100 rounded-xl">
                    <p class="text-xs text-yellow-800">
                        Email Anda belum diverifikasi.
                        <button form="send-verification" class="font-bold underline hover:text-yellow-900 focus:outline-none">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs text-green-600">Link verifikasi baru telah dikirim.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors shadow-sm flex items-center justify-center gap-2">
                Simpan Perubahan
                @if (session('status') === 'profile-updated')
                    <svg x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)" width="18" height="18" fill="none" viewBox="0 0 24 24" class="text-green-300">
                        <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                @endif
            </button>
        </div>
    </form>
</section>
