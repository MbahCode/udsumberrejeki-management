<x-modal id="edit-modal" title="Edit" size="xl" bodyClass="p-0">
    <div class="px-6 py-5">
        <div id="edit-modal-loading" class="flex items-center justify-center gap-3 py-12 text-sm text-slate-500">
            <span class="h-5 w-5 animate-spin rounded-full border-2 border-brand-200 border-t-brand-600" aria-hidden="true"></span>
            <span>Memuat form edit...</span>
        </div>

        <div id="edit-modal-error" class="hidden rounded-xl border border-red-200 bg-red-50 px-4 py-5 text-center">
            <p class="text-sm font-medium text-red-800">Form edit tidak dapat dimuat.</p>
            <p class="mt-1 text-xs text-red-600">Terjadi kendala saat mengambil data. Silakan coba lagi.</p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                <button type="button" id="edit-modal-retry"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                    Coba Lagi
                </button>
                <a id="edit-modal-open-page" href="#"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    Buka Halaman
                </a>
            </div>
        </div>

        <div id="edit-modal-content" class="min-w-0"></div>
    </div>
</x-modal>
