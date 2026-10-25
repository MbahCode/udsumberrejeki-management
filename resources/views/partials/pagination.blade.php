@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $paginator */
@endphp

<div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between" data-pagination>
    <p class="text-xs text-slate-500">
        @if ($paginator->total() > 0)
            Menampilkan
            <span class="font-medium text-slate-700">{{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-medium text-slate-700">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
            data
        @else
            Tidak ada data
        @endif
    </p>

    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-300">&larr; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 transition hover:bg-slate-50">&larr; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center px-2 py-1.5 text-xs text-slate-400">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                class="inline-flex min-w-[32px] items-center justify-center rounded-lg bg-brand-600 px-2.5 py-1.5 text-xs font-medium text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                                class="inline-flex min-w-[32px] items-center justify-center rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs text-slate-600 transition hover:bg-slate-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600 transition hover:bg-slate-50">Berikutnya &rarr;</a>
            @else
                <span class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-300">Berikutnya &rarr;</span>
            @endif
        </nav>
    @endif
</div>
