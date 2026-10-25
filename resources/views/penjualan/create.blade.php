@extends('layouts.app')

@section('title', 'Tambah Penjualan')
@section('subtitle', 'Catat penjualan garam kotak atau halus beserta pembayarannya')

@section('content')
    <div class="mx-auto max-w-2xl">
        <form action="{{ route('penjualan.store') }}" method="POST" id="saleForm"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf
            @include('partials.errors')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="pembeli" class="mb-1 block text-sm font-medium text-slate-700">Nama Pembeli <span class="text-red-500">*</span></label>
                    <input type="text" name="pembeli" id="pembeli" value="{{ old('pembeli') }}"
                        placeholder="Contoh: Toko Berkah" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="jenis" class="mb-1 block text-sm font-medium text-slate-700">Jenis Garam <span class="text-red-500">*</span></label>
                    <select name="jenis" id="jenis" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="kotak" @selected(old('jenis') === 'kotak')>Kotak (pcs) - stok {{ number_format($stokKotak, 0, ',', '.') }}</option>
                        <option value="halus" @selected(old('jenis') === 'halus')>Halus (ball) - stok {{ number_format($stokHalus, 0, ',', '.') }}</option>
                    </select>
                </div>
                <div>
                    <label for="jumlah" class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="harga_jual" class="mb-1 block text-sm font-medium text-slate-700">Harga / Satuan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_jual" id="harga_jual" value="{{ old('harga_jual') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="diskon" class="mb-1 block text-sm font-medium text-slate-700">Diskon (Rp)</label>
                <input type="number" step="0.01" min="0" name="diskon" id="diskon" value="{{ old('diskon', 0) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Potongan harga dalam Rupiah, otomatis dikurangi dari subtotal.</p>
            </div>

            <div class="grid grid-cols-1 gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm sm:grid-cols-3">
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Total</span>
                    <span id="totalPreview" class="font-semibold text-slate-800 sm:mt-1 sm:block">Rp 0</span>
                </div>
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Dibayar</span>
                    <span id="bayarPreview" class="font-semibold text-green-700 sm:mt-1 sm:block">Rp 0</span>
                </div>
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Sisa</span>
                    <span id="sisaPreview" class="font-semibold text-red-600 sm:mt-1 sm:block">Rp 0</span>
                </div>
            </div>

            {{-- Pembayaran --}}
            <div class="space-y-4 rounded-xl border border-slate-200 p-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800">Pembayaran</h3>
                    <p class="text-xs text-slate-400">Catat pembayaran tunai/transfer di sini. Sisa otomatis menjadi piutang.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="dibayar" class="mb-1 block text-sm font-medium text-slate-700">Jumlah Dibayar (Rp)</label>
                        <input type="number" step="0.01" min="0" name="dibayar" id="dibayar" value="{{ old('dibayar', 0) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <p class="mt-1 text-xs text-slate-400">Isi 0 bila belum dibayar.</p>
                    </div>
                    <div>
                        <label for="metode_bayar" class="mb-1 block text-sm font-medium text-slate-700">Metode Pembayaran</label>
                        <select name="metode_bayar" id="metode_bayar"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                            <option value="tunai" @selected(old('metode_bayar', 'tunai') === 'tunai')>Tunai (Kas)</option>
                            <option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer (Bank)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="jatuh_tempo" class="mb-1 block text-sm font-medium text-slate-700">Jatuh Tempo (opsional)</label>
                        <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    </div>
                    <div class="flex items-end">
                        <span id="statusPreview" class="w-full rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-center text-sm font-medium text-sky-700">Status: Lunas</span>
                    </div>
                </div>
            </div>

            <div>
                <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('catatan') }}</textarea>
            </div>

            <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center">
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Penjualan</button>
                <a href="{{ route('penjualan.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-sm text-slate-700 hover:bg-slate-50">Batal</a>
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
        const bayarPreview = document.getElementById('bayarPreview');
        const sisaPreview = document.getElementById('sisaPreview');
        const statusPreview = document.getElementById('statusPreview');

        function formatRp(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }

        function update() {
            const bruto = (parseFloat(jumlah.value) || 0) * (parseFloat(harga.value) || 0);
            const diskonVal = Math.min(parseFloat(diskon.value) || 0, bruto);
            const total = Math.max(bruto - diskonVal, 0);

            let bayar = parseFloat(dibayar.value) || 0;
            if (bayar < 0) { bayar = 0; }

            const sisa = Math.max(total - bayar, 0);

            totalPreview.textContent = formatRp(total);
            bayarPreview.textContent = formatRp(Math.min(bayar, total));
            sisaPreview.textContent = formatRp(sisa);

            if (total > 0 && bayar >= total) {
                statusPreview.textContent = 'Status: Lunas';
                statusPreview.className = 'w-full rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-center text-sm font-medium text-green-700';
            } else {
                statusPreview.textContent = 'Status: Belum Lunas (jadi piutang)';
                statusPreview.className = 'w-full rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-center text-sm font-medium text-amber-700';
            }

            dibayar.max = total > 0 ? total : '';
        }

        [jumlah, harga, diskon, dibayar].forEach(function (el) { el.addEventListener('input', update); });
        update();
    })();
</script>
@endpush
