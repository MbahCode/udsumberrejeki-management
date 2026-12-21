@extends('layouts.app')

@section('title', 'Edit Panen')
@section('subtitle', 'Ubah data panen')

@section('content')
    @php $embedded = request()->boolean('embed'); @endphp
    <div class="{{ $embedded ? '' : 'max-w-2xl' }}">
        <form action="{{ route('krosok.panen.update', $panen) }}" method="POST" id="edit_panenForm" enctype="multipart/form-data"
            class="space-y-5 {{ $embedded ? '' : 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm' }}">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="edit_petani_nama" class="mb-1 block text-sm font-medium text-slate-700">Nama Petani <span class="text-red-500">*</span></label>
                <input type="text" name="petani_nama" id="edit_petani_nama" list="edit_petaniList"
                    value="{{ old('petani_nama', $panen->petani?->nama) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <datalist id="edit_petaniList">
                    @foreach ($petaniNames as $nama)
                        <option value="{{ $nama }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="edit_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="edit_tanggal" value="{{ old('tanggal', $panen->tanggal?->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="edit_qty_kg" class="mb-1 block text-sm font-medium text-slate-700">Berat (kg) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="qty_kg" id="edit_qty_kg" value="{{ old('qty_kg', $panen->qty_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="edit_harga_per_kg" class="mb-1 block text-sm font-medium text-slate-700">Harga / kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_per_kg" id="edit_harga_per_kg" value="{{ old('harga_per_kg', $panen->harga_per_kg) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div class="rounded-lg border border-brand-200 bg-brand-50 px-4 py-3">
                <p class="text-sm text-brand-800">Total Harga: <span id="edit_totalPreview" class="font-semibold">Rp 0</span></p>
            </div>

            <div>
                <label for="edit_dibayar" class="mb-1 block text-sm font-medium text-slate-700">Dibayar (Rp)</label>
                <input type="number" step="0.01" min="0" name="dibayar" id="edit_dibayar" value="{{ old('dibayar', $panen->terbayar) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Sisa otomatis menjadi hutang ke petani.</p>
            </div>

            <x-bukti-photo prefix="panen_edit_{{ $panen->id }}" name="foto_bukti" label="Foto Bukti Pembayaran"
                :existing="$panen" existing-jenis="bukti_bayar"
                help="jpg/jpeg/png/webp, maksimal 3 MB. Boleh dikosongkan." />

            <div>
                <label for="edit_catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="edit_catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('catatan', $panen->catatan) }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('krosok.panen.index') }}" data-edit-cancel
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    <x-icon name="close" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
                    <x-icon name="check" class="h-4 w-4" />
                    <span>Update</span>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const qty = document.getElementById('edit_qty_kg');
        const harga = document.getElementById('edit_harga_per_kg');
        const preview = document.getElementById('edit_totalPreview');
        const dibayar = document.getElementById('edit_dibayar');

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
