@extends('layouts.app')

@section('title', 'Edit Pembelian')
@section('subtitle', 'Ubah data pembelian')

@section('content')
    <div class="max-w-3xl">
        <form action="{{ route('krosok.pembelian.update', $pembelian) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-slate-700 mb-1">Supplier <span class="text-red-500">*</span></label>
                    <select name="supplier_id" id="supplier_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $pembelian->supplier_id) == $supplier->id)>{{ $supplier->nama }} ({{ $supplier->kode }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $pembelian->tanggal?->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="no_nota" class="block text-sm font-medium text-slate-700 mb-1">No Nota</label>
                <input type="text" name="no_nota" id="no_nota" value="{{ old('no_nota', $pembelian->no_nota) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="qty_kg" class="block text-sm font-medium text-slate-700 mb-1">Qty (kg) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="qty_kg" id="qty_kg" value="{{ old('qty_kg', $pembelian->qty_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
                <div>
                    <label for="qty_zak" class="block text-sm font-medium text-slate-700 mb-1">Qty (zak) <span class="text-red-500">*</span></label>
                    <input type="number" min="0" name="qty_zak" id="qty_zak" value="{{ old('qty_zak', $pembelian->qty_zak) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="harga_per_kg" class="block text-sm font-medium text-slate-700 mb-1">Harga / kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_per_kg" id="harga_per_kg" value="{{ old('harga_per_kg', $pembelian->harga_per_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
                <div>
                    <label for="harga_per_zak" class="block text-sm font-medium text-slate-700 mb-1">Harga / zak (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_per_zak" id="harga_per_zak" value="{{ old('harga_per_zak', $pembelian->harga_per_zak) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="metode_bayar" class="block text-sm font-medium text-slate-700 mb-1">Metode Bayar <span class="text-red-500">*</span></label>
                    <select name="metode_bayar" id="metode_bayar" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                        <option value="tunai" @selected(old('metode_bayar', $pembelian->metode_bayar) === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('metode_bayar', $pembelian->metode_bayar) === 'transfer')>Transfer</option>
                        <option value="utang" @selected(old('metode_bayar', $pembelian->metode_bayar) === 'utang')>Utang</option>
                    </select>
                </div>
                <div>
                    <label for="jatuh_tempo" class="block text-sm font-medium text-slate-700 mb-1">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo" id="jatuh_tempo" value="{{ old('jatuh_tempo', $pembelian->jatuh_tempo?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                </div>
            </div>

            <div class="bg-brand-50 border border-brand-200 rounded-lg px-4 py-3">
                <p class="text-sm text-brand-800">Total Harga: <span id="totalPreview" class="font-semibold">Rp 0</span></p>
            </div>

            <div>
                <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                <textarea name="catatan" id="catatan" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">{{ old('catatan', $pembelian->catatan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Update</button>
                <a href="{{ route('krosok.pembelian.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const fields = ['qty_kg', 'qty_zak', 'harga_per_kg', 'harga_per_zak'];
        const preview = document.getElementById('totalPreview');
        function formatRp(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }
        function update() {
            const qtyKg = parseFloat(document.getElementById('qty_kg').value) || 0;
            const qtyZak = parseFloat(document.getElementById('qty_zak').value) || 0;
            const hargaKg = parseFloat(document.getElementById('harga_per_kg').value) || 0;
            const hargaZak = parseFloat(document.getElementById('harga_per_zak').value) || 0;
            preview.textContent = formatRp((qtyKg * hargaKg) + (qtyZak * hargaZak));
        }
        fields.forEach(function (id) {
            document.getElementById(id).addEventListener('input', update);
        });
        update();
    })();
</script>
@endpush
