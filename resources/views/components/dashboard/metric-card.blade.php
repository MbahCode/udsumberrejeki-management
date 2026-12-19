@props([
    'label',
    'value',
    'note' => '',
    'icon' => 'chart-bar',
    'tone' => 'teal',
    'href' => '#',
])

@php
    $tones = [
        'teal' => 'bg-teal-100 text-teal-700 ring-teal-200',
        'emerald' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
        'sky' => 'bg-sky-100 text-sky-700 ring-sky-200',
        'violet' => 'bg-violet-100 text-violet-700 ring-violet-200',
        'gold' => 'bg-gold-100 text-gold-700 ring-gold-200',
        'rose' => 'bg-rose-100 text-rose-700 ring-rose-200',
    ];

    $toneStyle = $tones[$tone] ?? $tones['teal'];
@endphp

<a {{ $attributes->merge(['class' => 'glass-panel-soft group relative overflow-hidden rounded-2xl p-4 transition duration-200 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-lg hover:shadow-brand-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 active:translate-y-0 sm:p-5']) }} href="{{ $href }}">
    <span class="absolute inset-x-5 top-0 h-px bg-gradient-to-r from-transparent via-brand-400/60 to-transparent"></span>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500 sm:text-xs">{{ $label }}</p>
            <p class="mt-2 break-words text-lg font-semibold leading-tight tabular-nums text-slate-900 sm:text-xl">{{ $value }}</p>
            @if ($note !== '')
                <p class="mt-1.5 text-[11px] font-medium leading-snug text-slate-500 sm:text-xs">{{ $note }}</p>
            @endif
        </div>
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ring-1 {{ $toneStyle }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
</a>
