@props(['active', 'icon'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-2.5 px-5 py-2.5 bg-primary text-white rounded-xl font-bold text-xs uppercase tracking-widest shadow-lg shadow-primary/20 transition-all duration-300'
            : 'flex items-center gap-2.5 px-5 py-2.5 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-xl font-bold text-xs uppercase tracking-widest transition-all duration-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if(isset($icon))
        <i data-lucide="{{ $icon }}" class="w-4 h-4 {{ ($active ?? false) ? 'text-white' : 'text-slate-400' }}"></i>
    @endif
    {{ $slot }}
</a>
