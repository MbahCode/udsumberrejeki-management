@extends('layouts.app')

@section('title', 'Edit Penjualan')
@section('subtitle', 'Invoice ' . $sale->kode_invoice)

@section('content')
    @php $embedded = request()->boolean('embed'); @endphp
    <div class="{{ $embedded ? '' : 'mx-auto max-w-2xl' }}">
        <form action="{{ route('penjualan.update', $sale) }}" method="POST" id="edit_saleForm"
            class="space-y-5 {{ $embedded ? '' : 'rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6' }}">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="edit_pembeli" class="mb-1 block text-sm font-medium text-slate-700">Nama Pembeli <span class="text-red-500">*</span></label>
                    <input type="text" name="pembeli" id="edit_pembeli" value="{{ old('pembeli', $sale->customer?->nama) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="edit_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="edit_tanggal" value="{{ old('tanggal', $sale->tanggal?->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="edit_jenis" class="mb-1 block text-sm font-medium text-slate-700">Jenis Garam <span class="text-red-500">*</span></label>
                    <select name="jenis" id="edit_jenis" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="kotak" @selected(old('jenis', $jenis) === 'kotak')>Kotak (pcs) - stok {{ number_format($stokKotak, 0, ',', '.') }}</option>
                        <option value="halus" @selected(old('jenis', $jenis) === 'halus')>Halus (ball) - stok {{ number_format($stokHalus, 0, ',', '.') }}</option>
                    </select>
                </div>
                <div>
                    <label for="edit_jumlah" class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" min="1" name="jumlah" id="edit_jumlah" value="{{ old('jumlah', $item?->qty) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="edit_harga_jual" class="mb-1 block text-sm font-medium text-slate-700">Harga / Satuan (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_jual" id="edit_harga_jual" value="{{ old('harga_jual', $item?->harga_jual) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="edit_diskon" class="mb-1 block text-sm font-medium text-slate-700">Diskon (Rp)</label>
                <input type="number" step="0.01" min="0" name="diskon" id="edit_diskon" value="{{ old('diskon', $sale->diskon) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-2 rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm sm:grid-cols-3">
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Total</span>
                    <span id="edit_totalPreview" class="font-semibold text-slate-800 sm:mt-1 sm:block">Rp 0</span>
                </div>
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Dibayar</span>
                    <span id="edit_bayarPreview" class="font-semibold text-green-700 sm:mt-1 sm:block">Rp 0</span>
                </div>
                <div class="flex items-center justify-between sm:block">
                    <span class="text-slate-500">Sisa</span>
                    <span id="edit_sisaPreview" class="font-semibold text-red-600 sm:mt-1 sm:block">Rp 0</span>
                </div>
            </div>

            <div class="space-y-4 rounded-xl border border-slate-200 p-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800">Pembayaran</h3>
                    <p class="text-xs text-slate-400">Perubahan akan menghitung ulang stok, piutang, dan kas.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="edit_dibayar" class="mb-1 block text-sm font-medium text-slate-700">Jumlah Dibayar (Rp)</label>
                        <input type="number" step="0.01" min="0" name="dibayar" id="edit_dibayar"
                            value="{{ old('dibayar', $sale->total - $sale->sisa_bayar) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <p class="mt-1 text-xs text-slate-400">Isi 0 bila belum dibayar.</p>
                    </div>
                    <div>
                        <label for="edit_metode_bayar" class="mb-1 block text-sm font-medium text-slate-700">Metode Pembayaran</label>
                        @php $metodeTerpilih = old('metode_bayar', $sale->metode_bayar === 'transfer' ? 'transfer' : 'tunai'); @endphp
                        <select name="metode_bayar" id="edit_metode_bayar"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                            <option value="tunai" @selected($metodeTerpilih === 'tunai')>Tunai (Kas)</option>
                            <option value="transfer" @selected($metodeTerpilih === 'transfer')>Transfer (Bank)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit_jatuh_tempo" class="mb-1 block text-sm font-medium text-slate-700">Jatuh Tempo (opsional)</label>
                    <input type="date" name="jatuh_tempo" id="edit_jatuh_tempo" value="{{ old('jatuh_tempo', $sale->jatuh_tempo?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="edit_catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="edit_catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('catatan', $sale->catatan) }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('penjualan.show', $sale) }}" data-edit-cancel
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    <x-icon name="close" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
                    <x-icon name="check" class="h-4 w-4" />
                    <span>Update Penjualan</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const jumlah = document.getElementById('edit_jumlah');
        const harga = document.getElementById('edit_harga_jual');
        const diskon = document.getElementById('edit_diskon');
        const dibayar = document.getElementById('edit_dibayar');
        const totalPreview = document.getElementById('edit_totalPreview');
        const bayarPreview = document.getElementById('edit_bayarPreview');
        const sisaPreview = document.getElementById('edit_sisaPreview');

        function formatRp(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }

        function update() {
            const bruto = (parseFloat(jumlah.value) || 0) * (parseFloat(harga.value) || 0);
            const diskonVal = Math.min(parseFloat(diskon.value) || 0, bruto);
            const total = Math.max(bruto - diskonVal, 0);
            let bayar = parseFloat(dibayar.value) || 0;
            if (bayar < 0) { bayar = 0; }

            totalPreview.textContent = formatRp(total);
            bayarPreview.textContent = formatRp(Math.min(bayar, total));
            sisaPreview.textContent = formatRp(Math.max(total - bayar, 0));
            dibayar.max = total > 0 ? total : '';
        }

        [jumlah, harga, diskon, dibayar].forEach(function (el) { el.addEventListener('input', update); });
        update();
    })();
</script>
@endpush
