@extends('layouts.app')

@section('title', 'Edit Produksi')
@section('subtitle', 'Batch ' . $produksi->kode_batch)

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('krosok.produksi.update', $produksi) }}" method="POST"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                <x-icon name="archive" class="h-5 w-5 text-teal-600" />
                <p class="text-sm text-slate-700">Stok krosok saat ini:
                    <span class="font-semibold text-slate-900">{{ number_format($stokKrosok, 0, ',', '.') }} kg</span>
                </p>
            </div>

            <div>
                <label for="tanggal_produksi" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Produksi <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_produksi" id="tanggal_produksi" value="{{ old('tanggal_produksi', $produksi->tanggal_produksi?->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="hasil_kotak_pcs" class="mb-1 block text-sm font-medium text-slate-700">Garam Kotak (pcs)</label>
                    <input type="number" min="0" name="hasil_kotak_pcs" id="hasil_kotak_pcs" value="{{ old('hasil_kotak_pcs', $produksi->hasil_kotak_pcs) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="hasil_halus_ball" class="mb-1 block text-sm font-medium text-slate-700">Garam Halus (ball)</label>
                    <input type="number" min="0" name="hasil_halus_ball" id="hasil_halus_ball" value="{{ old('hasil_halus_ball', $produksi->hasil_halus_ball) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="total_kg_pakai" class="mb-1 block text-sm font-medium text-slate-700">Krosok Dipakai (kg)</label>
                <input type="number" step="0.01" min="0" name="total_kg_pakai" id="total_kg_pakai" value="{{ old('total_kg_pakai', $produksi->total_kg_pakai) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div>
                <label for="keterangan" class="mb-1 block text-sm font-medium text-slate-700">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('keterangan', $produksi->keterangan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700">Update</button>
                <a href="{{ route('krosok.produksi.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
