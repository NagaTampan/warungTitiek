<div class="card p-5">
    {{-- QR Box with Upload Overlay --}}
    <div class="relative group mx-auto mb-4" style="width:220px;">
        <div class="qr-box flex flex-col items-center justify-center p-5 overflow-hidden transition-all duration-300 group-hover:border-blue-600">
            @if($current_qris_path)
                <img src="{{ asset('storage/' . $current_qris_path) }}" alt="QRIS" class="w-[180px] h-[180px] object-contain">
            @else
                <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="10" y="10" width="56" height="56" rx="4" fill="#1d4ed8" />
                    <rect x="20" y="20" width="36" height="36" rx="2" fill="#fff" />
                    <rect x="28" y="28" width="20" height="20" rx="1" fill="#1d4ed8" />
                    <rect x="114" y="10" width="56" height="56" rx="4" fill="#1d4ed8" />
                    <rect x="124" y="20" width="36" height="36" rx="2" fill="#fff" />
                    <rect x="132" y="28" width="20" height="20" rx="1" fill="#1d4ed8" />
                    <rect x="10" y="114" width="56" height="56" rx="4" fill="#1d4ed8" />
                    <rect x="20" y="124" width="36" height="36" rx="2" fill="#fff" />
                    <rect x="28" y="132" width="20" height="20" rx="1" fill="#1d4ed8" />
                    <rect x="80" y="10" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="95" y="10" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="80" y="25" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="80" y="40" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="95" y="40" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="10" y="80" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="25" y="80" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="10" y="95" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="40" y="80" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="40" y="95" width="10" height="10" rx="1" fill="#1d4ed8" />
                    <rect x="55" y="80" width="10" height="10" rx="1" fill="#1d4ed8" />
                </svg>
            @endif
        </div>

        {{-- Black Overlay on Hover --}}
        <label for="qris-upload" class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center cursor-pointer rounded-3xl border-4 border-blue-500 border-dashed m-[2px]">
            <svg width="32" height="32" fill="none" viewBox="0 0 24 24" class="text-white mb-2">
                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="text-white font-black text-xs uppercase tracking-widest">{{ $current_qris_path ? 'Ganti Gambar' : 'Upload Gambar' }}</span>
            <input type="file" id="qris-upload" wire:model="qris_image" class="hidden" accept="image/*">
        </label>

        {{-- Loading Indicator --}}
        <div wire:loading wire:target="qris_image" class="absolute inset-0 bg-white/80 flex items-center justify-center rounded-3xl z-20">
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-[10px] font-black text-blue-600 mt-2 uppercase tracking-tighter">Mengunggah...</span>
            </div>
        </div>
    </div>

    {{-- Nama & ID --}}
    <div class="text-center mb-4">
        <p class="font-black text-slate-900 text-lg" style="font-family:'Nunito',sans-serif;">{{ $warung_name }}</p>
        <p class="text-slate-500 font-semibold text-sm">ID: <span class="text-blue-700 font-bold">{{ $qris_id }}</span></p>
    </div>

    {{-- Tombol aksi --}}
    <div class="flex gap-3" x-data="{ 
        shareQris() {
            if (navigator.share) {
                navigator.share({
                    title: 'QRIS {{ $warung_name }}',
                    text: 'Silakan scan QRIS ini untuk pembayaran di {{ $warung_name }}',
                    url: '{{ $current_qris_path ? asset('storage/' . $current_qris_path) : '' }}' || window.location.href
                }).catch(console.error);
            } else {
                alert('Fitur berbagi tidak didukung di browser ini. Silakan simpan gambar lalu bagikan manual.');
            }
        }
    }">
        @if($current_qris_path)
            <a href="{{ asset('storage/' . $current_qris_path) }}" download="QRIS_{{ Str::slug($warung_name) }}.png" class="btn-primary flex-1 py-4 text-lg flex items-center justify-center gap-2">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
                    <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Simpan
            </a>
        @else
            <button onclick="alert('Silakan upload gambar QRIS terlebih dahulu.')" class="btn-primary flex-1 py-4 text-lg flex items-center justify-center gap-2 opacity-50">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
                    <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Simpan
            </button>
        @endif

        <button @click="shareQris()" class="btn-primary flex-1 py-4 text-lg flex items-center justify-center gap-2">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24">
                <path d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Bagikan
        </button>
    </div>
</div>
