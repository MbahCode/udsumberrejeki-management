@props([
    'label',
    'value',
    'note' => '',
    'icon' => 'chart-bar',
    'tone' => 'indigo',
    'href' => '#',
])

@php
    $tones = [
        'emerald' => [
            'bar' => 'from-emerald-400 via-teal-400 to-cyan-400',
            'icon' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
            'value' => 'text-emerald-700',
        ],
        'sky' => [
            'bar' => 'from-sky-400 via-cyan-400 to-blue-400',
            'icon' => 'bg-sky-50 text-sky-600 ring-sky-100',
            'value' => 'text-sky-700',
        ],
        'amber' => [
            'bar' => 'from-amber-400 via-orange-400 to-rose-400',
            'icon' => 'bg-amber-50 text-amber-600 ring-amber-100',
            'value' => 'text-amber-700',
        ],
        'violet' => [
            'bar' => 'from-violet-400 via-purple-400 to-fuchsia-400',
            'icon' => 'bg-violet-50 text-violet-600 ring-violet-100',
            'value' => 'text-violet-700',
        ],
        'rose' => [
            'bar' => 'from-rose-400 via-pink-400 to-fuchsia-400',
            'icon' => 'bg-rose-50 text-rose-600 ring-rose-100',
            'value' => 'text-rose-700',
        ],
        'indigo' => [
            'bar' => 'from-brand-400 via-indigo-400 to-violet-400',
            'icon' => 'bg-brand-50 text-brand-600 ring-brand-100',
            'value' => 'text-brand-700',
        ],
    ];

    $toneStyle = $tones[$tone] ?? $tones['indigo'];
@endphp

<a href="{{ $href }}"
    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-lg hover:shadow-brand-500/10 active:translate-y-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 sm:p-4"
    {{ $attributes }}>
    <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $toneStyle['bar'] }}"></span>
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 sm:text-xs">{{ $label }}</p>
            <p class="mt-1.5 break-words text-[17px] font-bold leading-tight tabular-nums {{ $toneStyle['value'] }} sm:text-xl">{{ $value }}</p>
            @if ($note !== '')
                <p class="mt-1 text-[11px] font-medium text-slate-400 sm:text-xs">{{ $note }}</p>
            @endif
        </div>
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl ring-1 {{ $toneStyle['icon'] }} sm:h-10 sm:w-10">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>
</a>
