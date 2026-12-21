@extends('layouts.app')

@section('title', 'Produksi Garam')
@section('subtitle', 'Catat produksi harian garam kotak dan halus')

@section('actions')
    <button type="button" data-modal-open="produksi-add-modal"
        class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Produksi</span>
    </button>
@endsection

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('krosok.produksi.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari kode batch / keterangan...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('krosok.produksi.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Krosok Dipakai</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalKrosok, 0, ',', '.') }} kg</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Garam Kotak</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalKotak, 0, ',', '.') }} pcs</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Garam Halus</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalHalus, 0, ',', '.') }} ball</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Produksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Kode Batch</th>
                        <th class="px-5 py-3 text-right">Krosok Dipakai</th>
                        <th class="px-5 py-3 text-right">Garam Kotak</th>
                        <th class="px-5 py-3 text-right">Garam Halus</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($productions as $production)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $production->tanggal_produksi?->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $production->kode_batch }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->total_kg_pakai, 0, ',', '.') }} kg</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->hasil_kotak_pcs, 0, ',', '.') }} pcs</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->hasil_halus_ball, 0, ',', '.') }} ball</td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('krosok.produksi.show', $production) }}" title="Detail" data-detail-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50"><x-icon name="eye" class="h-4 w-4" /></a>
                                    <a href="{{ route('krosok.produksi.edit', $production) }}" title="Edit" data-edit-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <form action="{{ route('krosok.produksi.destroy', $production) }}" method="POST" class="inline"
                                        data-confirm data-confirm-title="Hapus produksi?" data-confirm-message="Batch {{ $production->kode_batch }} akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data produksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $productions->links() }}
    </div>
    </div>

    <x-modal id="produksi-add-modal" title="Tambah Produksi" subtitle="Catat proses selep dan hasil garam jadi" size="xl">
        <form action="{{ route('krosok.produksi.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('partials.errors')

            <div class="flex items-center gap-3 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3">
                <x-icon name="archive" class="h-5 w-5 text-sky-700" />
                <p class="text-sm text-slate-700">Stok krosok saat ini:
                    <span class="font-semibold text-slate-900">{{ number_format($stokKrosok, 0, ',', '.') }} kg</span>
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="mb-3 text-sm font-semibold text-slate-700">Proses Selep</p>
                    <div class="space-y-3">
                        <div>
                            <label for="produksi_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Produksi <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_produksi" id="produksi_tanggal" value="{{ old('tanggal_produksi', now()->format('Y-m-d')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="total_kg_pakai" class="mb-1 block text-sm font-medium text-slate-700">Krosok Diselep (kg)</label>
                            <input type="number" step="0.01" min="0" name="total_kg_pakai" id="total_kg_pakai" value="{{ old('total_kg_pakai', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="hasil_zak" class="mb-1 block text-sm font-medium text-slate-700">Hasil Selep (zak)</label>
                            <input type="number" min="0" name="hasil_zak" id="hasil_zak" value="{{ old('hasil_zak', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="mb-3 text-sm font-semibold text-slate-700">Input Stok Garam Jadi</p>
                    <div class="space-y-3">
                        <div>
                            <label for="hasil_kotak_pcs" class="mb-1 block text-sm font-medium text-slate-700">Garam Kotak (pcs)</label>
                            <input type="number" min="0" name="hasil_kotak_pcs" id="hasil_kotak_pcs" value="{{ old('hasil_kotak_pcs', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="hasil_halus_ball" class="mb-1 block text-sm font-medium text-slate-700">Garam Halus (ball)</label>
                            <input type="number" min="0" name="hasil_halus_ball" id="hasil_halus_ball" value="{{ old('hasil_halus_ball', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label for="keterangan" class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="2"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                Minimal isi salah satu: Zak / Garam Kotak / Garam Halus.
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="produksi-add-modal" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Produksi</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>window.openModal('produksi-add-modal');</script>
    @endif
@endpush
