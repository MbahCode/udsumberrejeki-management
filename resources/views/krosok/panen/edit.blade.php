@extends('layouts.app')

@section('title', 'Edit Panen')
@section('subtitle', 'Ubah data panen')

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('krosok.panen.update', $panen) }}" method="POST" id="panenForm" enctype="multipart/form-data"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="petani_nama" class="mb-1 block text-sm font-medium text-slate-700">Nama Petani <span class="text-red-500">*</span></label>
                <input type="text" name="petani_nama" id="petani_nama" list="petaniList"
                    value="{{ old('petani_nama', $panen->petani?->nama) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <datalist id="petaniList">
                    @foreach ($petaniNames as $nama)
                        <option value="{{ $nama }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $panen->tanggal?->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="qty_kg" class="mb-1 block text-sm font-medium text-slate-700">Berat (kg) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="qty_kg" id="qty_kg" value="{{ old('qty_kg', $panen->qty_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="harga_per_kg" class="mb-1 block text-sm font-medium text-slate-700">Harga / kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_per_kg" id="harga_per_kg" value="{{ old('harga_per_kg', $panen->harga_per_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div class="rounded-lg border border-brand-200 bg-brand-50 px-4 py-3">
                <p class="text-sm text-brand-800">Total Harga: <span id="totalPreview" class="font-semibold">Rp 0</span></p>
            </div>

            <div>
                <label for="dibayar" class="mb-1 block text-sm font-medium text-slate-700">Dibayar (Rp)</label>
                <input type="number" step="0.01" min="0" name="dibayar" id="dibayar" value="{{ old('dibayar', $panen->terbayar) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Sisa otomatis menjadi hutang ke petani.</p>
            </div>

            <div>
                <label for="foto_bukti" class="mb-1 block text-sm font-medium text-slate-700">Foto Bukti Pembayaran <span class="text-slate-400">(opsional)</span></label>
                @if ($panen->attachment('bukti_bayar'))
                    <div class="mb-2 flex items-center gap-3">
                        <a href="{{ $panen->attachmentUrl('bukti_bayar') }}" target="_blank" rel="noopener">
                            <img src="{{ $panen->attachmentUrl('bukti_bayar') }}" alt="Foto bukti" class="h-16 w-16 rounded-lg border border-slate-200 object-cover">
                        </a>
                        <p class="text-xs text-slate-400">Foto saat ini &mdash; unggah foto baru untuk mengganti.</p>
                    </div>
                @endif
                <input type="file" name="foto_bukti" id="foto_bukti"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">
                <p class="mt-1 text-xs text-slate-400">jpg/jpeg/png/webp, maksimal 3 MB. Boleh dikosongkan.</p>
            </div>

            <div>
                <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('catatan', $panen->catatan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Update</button>
                <a href="{{ route('krosok.panen.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const qty = document.getElementById('qty_kg');
        const harga = document.getElementById('harga_per_kg');
        const preview = document.getElementById('totalPreview');
        const dibayar = document.getElementById('dibayar');

        function formatRp(value) {
            return 'Rp ' + Math.round(value).toLocaleString('id-ID');
        }

        function update() {
            const total = (parseFloat(qty.value) || 0) * (parseFloat(harga.value) || 0);
            preview.textContent = formatRp(total);
            dibayar.placeholder = formatRp(total);
        }

        [qty, harga].forEach(function (el) { el.addEventListener('input', update); });
        update();
    })();
</script>
@endpush
