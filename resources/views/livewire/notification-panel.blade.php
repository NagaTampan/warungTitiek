<div class="relative" x-data="{ openNotif: false }" wire:poll.60s="loadNotifications">
    {{-- Bell Icon --}}
    <button @click="openNotif = !openNotif" @click.away="openNotif = false" class="relative p-2 rounded-full bg-slate-50 hover:bg-slate-100 transition-colors focus:outline-none">
        <svg width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="#334155" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @if($unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-red-500 items-center justify-center text-[9px] font-bold text-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
            </span>
        @endif
    </button>

    {{-- Dropdown Panel --}}
    <div x-show="openNotif" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 md:w-96 bg-white rounded-2xl shadow-xl border border-slate-100 z-50 overflow-hidden"
         style="display: none;">
        
        {{-- Header --}}
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <p class="font-bold text-slate-800">Notifikasi</p>
                <p class="text-xs text-slate-500">Pemberitahuan terbaru Anda</p>
            </div>
            @if($unreadCount > 0)
                <button wire:click="markAllAsRead" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors px-2 py-1 bg-blue-50 rounded-lg">
                    Tandai Semua Dibaca
                </button>
            @endif
        </div>

        {{-- List --}}
        <div class="max-h-[360px] overflow-y-auto">
            @forelse($notifications as $notif)
                @php 
                    $data = $notif->data; 
                    // Set default colors/icons if not present in data
                    $bg = $data['bg'] ?? 'bg-blue-50';
                    $color = $data['color'] ?? 'text-blue-500';
                    $icon = $data['icon'] ?? 'bell';
                @endphp
                <div class="px-4 py-3 border-b border-slate-50 hover:bg-slate-50 transition-colors flex gap-3 cursor-pointer group relative" wire:click="markAsRead('{{ $notif->id }}')">
                    
                    {{-- Icon Badge --}}
                    <div class="w-10 h-10 rounded-full {{ $bg }} {{ $color }} flex items-center justify-center flex-shrink-0 mt-1">
                        @if($icon == 'alert-triangle')
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @elseif($icon == 'shopping-cart')
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @elseif($icon == 'sparkles')
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @else
                            <svg width="20" height="20" fill="none" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        @endif
                    </div>
                    
                    {{-- Content --}}
                    <div class="flex-1">
                        <p class="text-sm font-bold text-slate-800 mb-0.5">{{ $data['title'] ?? 'Notifikasi' }}</p>
                        <p class="text-xs text-slate-600 leading-snug">{{ $data['message'] ?? '' }}</p>
                        <p class="text-[10px] text-slate-400 mt-1 font-semibold">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>

                    {{-- Unread Dot --}}
                    @if(is_null($notif->read_at))
                        <div class="w-2 h-2 rounded-full bg-blue-500 mt-2"></div>
                    @endif
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-10 px-4 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                        <svg width="32" height="32" fill="none" viewBox="0 0 24 24" class="text-slate-300">
                            <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Semua Terbaca!</p>
                    <p class="text-xs text-slate-500 mt-1">Anda tidak memiliki notifikasi baru saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
