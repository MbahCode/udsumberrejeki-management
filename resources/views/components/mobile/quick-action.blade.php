@props([
    'label',
    'icon' => 'plus',
    'href' => '#',
    'tone' => 'indigo',
])

@php
    $tones = [
        'emerald' => 'from-emerald-400 to-teal-500 shadow-emerald-500/25',
        'sky' => 'from-sky-400 to-blue-500 shadow-sky-500/25',
        'amber' => 'from-amber-400 to-orange-500 shadow-amber-500/25',
        'violet' => 'from-violet-400 to-fuchsia-500 shadow-violet-500/25',
        'brand' => 'from-brand-500 to-indigo-500 shadow-brand-500/25',
    ];

    $toneStyle = $tones[$tone] ?? $tones['brand'];
@endphp

<a href="{{ $href }}"
    class="flex min-h-[58px] flex-1 flex-col items-center justify-center gap-1 rounded-xl px-1 py-2 text-[11px] font-semibold text-slate-500 transition duration-150 hover:bg-brand-50 hover:text-brand-700 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
    aria-label="{{ $label }}" {{ $attributes }}>
    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br {{ $toneStyle }} text-white shadow-sm">
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
    <span class="truncate">{{ $label }}</span>
</a>
