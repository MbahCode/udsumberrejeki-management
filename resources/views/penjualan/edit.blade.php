@extends('layouts.app')

@section('title', 'Edit Penjualan')
@section('subtitle', 'Invoice ' . $sale->kode_invoice)

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('penjualan.update', $sale) }}" method="POST" id="saleForm"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="pembeli" class="mb-1 block text-sm font-medium text-slate-700">Nama Pembeli <span class="text-red-500">*</span></label>
                    <input type="text" name="pembeli" id="pembeli" value="{{ old('pembeli', $sale->customer?->nama) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $sale->tanggal?->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="jenis" class="mb-1 block text-sm font-medium text-slate-700">Jenis Garam <span class="text-red-500">*</span></label>
                    <select name="jenis" id="jenis" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                        <option value="kotak" @selected(old('jenis', $jenis) === 'kotak')>Kotak (pcs) - stok {{ number_format($stokKotak, 0, ',', '.') }}</option>
                        <option value="halus" @selected(old('jenis', $jenis) === 'halus')>Halus (ball) - stok {{ number_format($stokHalus, 0, ',', '.') }}</option>
                    </select>
                </div>
                <div>
                    <label for="jumlah" class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah', $item?->qty) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
                <div>
                    <label for="harga_jual" class="mb-1 block text-sm font-medium text-slate-700">Harga / Satuan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_jual" id="harga_jual" value="{{ old('harga_jual', $item?->harga_jual) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="diskon" class="mb-1 block text-sm font-medium text-slate-700">Diskon (Rp)</label>
                <input type="number" step="0.01" min="0" name="diskon" id="diskon" value="{{ old('diskon', $sale->diskon) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            </div>

            <div class="rounded-lg border border-teal-200 bg-teal-50 px-4 py-3">
                <p class="text-sm text-teal-800">Total: <span id="totalPreview" class="font-semibold">Rp 0</span></p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="dibayar" class="mb-1 block text-sm font-medium text-slate-700">Dibayar (Rp)</label>
                    <input type="number" step="0.01" min="0" name="dibayar" id="dibayar" value="{{ old('dibayar', $sale->dp_jumlah) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                    <p class="mt-1 text-xs text-slate-400">Sisa otomatis menjadi piutang.</p>
                </div>
                <div>
                    <label for="jatuh_tempo" class="mb-1 block text-sm font-medium text-slate-700">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo', $sale->jatuh_tempo?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                <span class="text-slate-500">Sisa Bayar:</span>
                <span id="sisaPreview" class="font-semibold text-slate-800">Rp 0</span>
            </div>

            <div>
                <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ old('catatan', $sale->catatan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700">Update Penjualan</button>
                <a href="{{ route('penjualan.show', $sale) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const jumlah = document.getElementById('jumlah');
        const harga = document.getElementById('harga_jual');
        const diskon = document.getElementById('diskon');
        const dibayar = document.getElementById('dibayar');
        const totalPreview = document.getElementById('totalPreview');
        const sisaPreview = document.getElementById('sisaPreview');

        function formatRp(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }

        function update() {
            const bruto = (parseFloat(jumlah.value) || 0) * (parseFloat(harga.value) || 0);
            const diskonVal = Math.min(parseFloat(diskon.value) || 0, bruto);
            const total = Math.max(bruto - diskonVal, 0);
            const bayar = parseFloat(dibayar.value) || 0;
            const sisa = Math.max(total - bayar, 0);
            totalPreview.textContent = formatRp(total);
            sisaPreview.textContent = formatRp(sisa);
        }

        [jumlah, harga, diskon, dibayar].forEach(function (el) { el.addEventListener('input', update); });
        update();
    })();
</script>
@endpush
