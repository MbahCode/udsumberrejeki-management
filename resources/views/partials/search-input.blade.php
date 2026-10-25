@php
    $searchName = $searchName ?? 'search';
    $searchValue = request($searchName);
    $placeholder = $placeholder ?? 'Cari nama, transaksi, invoice, atau keterangan...';
@endphp

<div class="relative w-full sm:w-80">
    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
        <x-icon name="search" class="h-4 w-4" />
    </span>
    <input type="text" name="{{ $searchName }}" value="{{ $searchValue }}" placeholder="{{ $placeholder }}"
        autocomplete="off" data-search-input
        class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-9 text-sm focus:border-brand-500 focus:outline-none">
    <button type="button" data-search-clear
        class="{{ $searchValue ? '' : 'hidden' }} absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600"
        aria-label="Hapus pencarian">
        <x-icon name="close" class="h-4 w-4" />
    </button>
</div>
