<div id="pdf-preview" class="fixed inset-0 z-[75] hidden print:hidden" role="dialog" aria-modal="true" aria-labelledby="pdf-preview-title">
    <button type="button" data-pdf-close class="absolute inset-0 h-full w-full cursor-default bg-slate-900/40 backdrop-blur-sm" aria-label="Tutup pratinjau PDF"></button>

    <aside class="relative ml-auto flex h-full w-full max-w-3xl flex-col bg-white shadow-2xl">
        <div class="flex items-start justify-between gap-3 border-b border-slate-200 px-4 py-3 sm:px-5">
            <div class="min-w-0">
                <h2 id="pdf-preview-title" class="truncate text-sm font-semibold text-slate-800 sm:text-base">Pratinjau PDF</h2>
                <p class="mt-0.5 text-xs text-slate-500">Periksa laporan terlebih dahulu sebelum mengunduh.</p>
            </div>
            <button type="button" data-pdf-close class="-mr-1 rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup pratinjau">
                <x-icon name="close" class="h-5 w-5" />
            </button>
        </div>

        <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 bg-slate-50/70 px-4 py-3 sm:px-5">
            <a id="pdf-preview-open" href="#" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 sm:text-sm">
                Buka di Tab Baru
            </a>
            <a id="pdf-preview-download" href="#"
                class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-rose-700 sm:text-sm">
                <x-icon name="download" class="h-4 w-4" />
                <span>Unduh PDF</span>
            </a>
        </div>

        <div class="relative min-h-0 flex-1 bg-slate-100">
            <div id="pdf-preview-loading" class="absolute inset-0 z-10 flex items-center justify-center gap-3 bg-slate-50 text-sm text-slate-500">
                <span class="h-5 w-5 animate-spin rounded-full border-2 border-rose-200 border-t-rose-600" aria-hidden="true"></span>
                <span>Menyiapkan pratinjau PDF...</span>
            </div>
            <iframe id="pdf-preview-frame" title="Pratinjau dokumen PDF" class="h-full w-full border-0 bg-white opacity-0 transition-opacity"></iframe>
            <div id="pdf-preview-fallback" class="absolute inset-x-4 bottom-4 hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800 shadow-lg">
                Pratinjau tidak dapat ditampilkan di browser ini. Gunakan tombol <strong>Buka di Tab Baru</strong> atau <strong>Unduh PDF</strong>.
            </div>
        </div>
    </aside>
</div>
