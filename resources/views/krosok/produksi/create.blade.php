@extends('layouts.app')

@section('title', 'Tambah Produksi')
@section('subtitle', 'Catat proses selep dan hasil garam jadi')

@section('content')
    <div class="mx-auto max-w-6xl">
        <form action="{{ route('krosok.produksi.store') }}" method="POST" class="space-y-6">
            @csrf
            @include('partials.errors')

            <div class="flex items-center gap-3 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 shadow-sm">
                <x-icon name="archive" class="h-5 w-5 text-sky-700" />
                <p class="text-sm text-slate-700">Stok krosok saat ini:
                    <span class="font-semibold text-slate-900">{{ number_format($stokKrosok, 0, ',', '.') }} kg</span>
                    <span class="text-slate-500">({{ number_format($stokKrosok/100, 2, ',', '.') }} kwintal · {{ number_format($stokKrosok/1000, 3, ',', '.') }} ton)</span>
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Proses Selep --}}
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="text-base font-semibold text-slate-800">Proses Selep</h3>
                        <p class="text-xs text-slate-400">Input krosok yang digiling dan hasil zak</p>
                    </div>
                    <div class="space-y-4 p-5">
                        <div>
                            <label for="tanggal_produksi" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Produksi <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_produksi" id="tanggal_produksi" value="{{ old('tanggal_produksi', now()->format('Y-m-d')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                        </div>
                        <div>
                            <label for="total_kg_pakai" class="mb-1 block text-sm font-medium text-slate-700">Krosok Yang Diselep (kg)</label>
                            <input type="number" step="0.01" min="0" name="total_kg_pakai" id="total_kg_pakai" value="{{ old('total_kg_pakai', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p class="mt-1 text-xs text-slate-400">Berat krosok yang benar-benar digiling/selep.</p>
                        </div>
                        <div>
                            <label for="hasil_zak" class="mb-1 block text-sm font-medium text-slate-700">Hasil Selep (zak)</label>
                            <input type="number" min="0" name="hasil_zak" id="hasil_zak" value="{{ old('hasil_zak', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                            <p class="mt-1 text-xs text-slate-400">Jumlah zak hasil selep (akan dihitung dalam stok).</p>
                        </div>
                    </div>
                </div>

                {{-- Stok Garam Jadi --}}
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h3 class="text-base font-semibold text-slate-800">Input Stok Garam Jadi</h3>
                        <p class="text-xs text-slate-400">Masukkan hasil garam kotak dan garam halus</p>
                    </div>
                    <div class="space-y-4 p-5">
                        <div>
                            <label for="hasil_kotak_pcs" class="mb-1 block text-sm font-medium text-slate-700">Garam Kotak (pcs)</label>
                            <input type="number" min="0" name="hasil_kotak_pcs" id="hasil_kotak_pcs" value="{{ old('hasil_kotak_pcs', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                        </div>
                        <div>
                            <label for="hasil_halus_ball" class="mb-1 block text-sm font-medium text-slate-700">Garam Halus (ball)</label>
                            <input type="number" min="0" name="hasil_halus_ball" id="hasil_halus_ball" value="{{ old('hasil_halus_ball', 0) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
                        </div>
                        <div>
                            <label for="keterangan" class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="3" placeholder="Catatan produksi, shift, atau keterangan lainnya..."
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">
                            Minimal isi salah satu: Zak / Garam Kotak / Garam Halus.
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500/40">Simpan Produksi</button>
                <a href="{{ route('krosok.produksi.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2 text-sm text-slate-700 transition hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
