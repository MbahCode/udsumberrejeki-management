@props(['id', 'title', 'subtitle' => null, 'size' => 'md', 'bodyClass' => 'px-6 py-5'])

@php
    $sizeClass = match ($size) {
        'sm' => 'max-w-sm',
        'lg' => 'max-w-3xl',
        'xl' => 'max-w-5xl',
        default => 'max-w-xl',
    };
@endphp

<div id="{{ $id }}" data-modal class="fixed inset-0 z-[65] hidden items-start justify-center overflow-y-auto px-4 py-8 print:hidden" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
    <div data-modal-close="{{ $id }}" class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm"></div>
    <div class="relative w-full {{ $sizeClass }} transform rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-6 py-4">
            <div>
                <h3 id="{{ $id }}-title" class="text-base font-semibold text-slate-800">{{ $title }}</h3>
                <p id="{{ $id }}-subtitle" class="mt-0.5 text-sm text-slate-500 {{ $subtitle ? '' : 'hidden' }}">{{ $subtitle }}</p>
            </div>
            <button type="button" data-modal-close="{{ $id }}" class="-mr-1 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        <div class="{{ $bodyClass }}">
            {{ $slot }}
        </div>
    </div>
</div>
