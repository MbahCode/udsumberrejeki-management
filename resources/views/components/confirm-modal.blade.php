<div id="confirm-modal" class="fixed inset-0 z-[70] hidden items-center justify-center px-4 print:hidden" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div data-confirm-backdrop class="absolute inset-0 bg-slate-900/30 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-md transform rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl transition">
        <div class="flex items-start gap-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 17h.01"/><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
            </span>
            <div class="min-w-0 flex-1">
                <h3 id="confirm-modal-title" class="text-base font-semibold text-slate-800">Yakin akan menghapus?</h3>
                <p id="confirm-modal-message" class="mt-1 break-words text-sm text-slate-500">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <button type="button" data-confirm-cancel class="-mt-1 -mr-1 rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600" aria-label="Batal">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
            </button>
        </div>
        <form id="confirm-modal-form" method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            <button type="button" data-confirm-cancel class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Batal</button>
            <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">Ya, Hapus</button>
        </form>
    </div>
</div>
