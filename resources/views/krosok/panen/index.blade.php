@extends('layouts.app')

@section('title', 'Panen Garam Krosok')
@section('subtitle', 'Catat dan pantau panen garam krosok dari petani')

@section('actions')
    <button type="button" data-modal-open="panen-add-modal"
        class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Panen</span>
    </button>
@endsection

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('krosok.panen.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari nama petani / catatan...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <select name="status_bayar" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="belum_dibayar" @selected(request('status_bayar') === 'belum_dibayar')>Belum Dibayar</option>
                <option value="sebagian" @selected(request('status_bayar') === 'sebagian')>Sebagian</option>
                <option value="lunas" @selected(request('status_bayar') === 'lunas')>Lunas</option>
            </select>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('krosok.panen.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Data</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($harvests->total(), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Berat</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalKg, 0, ',', '.') }} kg</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Nilai</p>
            <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Panen</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Petani</th>
                        <th class="px-5 py-3 text-right">Berat (kg)</th>
                        <th class="px-5 py-3 text-right">Harga / kg</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($harvests as $harvest)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $harvest->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $harvest->petani?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($harvest->qty_kg, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($harvest->harga_per_kg, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-slate-800">Rp {{ number_format($harvest->total_harga, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                @if ($harvest->status_bayar === 'lunas')
                                    <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lunas</span>
                                @elseif ($harvest->status_bayar === 'sebagian')
                                    <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian</span>
                                @else
                                    <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('krosok.panen.show', $harvest) }}" title="Detail" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50"><x-icon name="eye" class="h-4 w-4" /></a>
                                    <a href="{{ route('krosok.panen.edit', $harvest) }}" title="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <form action="{{ route('krosok.panen.destroy', $harvest) }}" method="POST" class="inline"
                                        data-confirm data-confirm-title="Hapus panen?" data-confirm-message="Data panen tanggal {{ $harvest->tanggal?->format('d/m/Y') }} akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data panen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $harvests->links() }}
    </div>
    </div>

    <x-modal id="panen-add-modal" title="Tambah Panen" subtitle="Catat panen garam krosok dari petani">
        <form action="{{ route('krosok.panen.store') }}" method="POST" id="panenForm" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @include('partials.errors')

            <div>
                <label for="petani_nama" class="mb-1 block text-sm font-medium text-slate-700">Nama Petani <span class="text-red-500">*</span></label>
                <input type="text" name="petani_nama" id="petani_nama" list="petaniList" value="{{ old('petani_nama') }}"
                    placeholder="Contoh: Pak Budi" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <datalist id="petaniList">
                    @foreach ($petaniNames as $nama)
                        <option value="{{ $nama }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="panen_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="panen_tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="qty_kg" class="mb-1 block text-sm font-medium text-slate-700">Berat (kg) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="qty_kg" id="qty_kg" value="{{ old('qty_kg') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="harga_per_kg" class="mb-1 block text-sm font-medium text-slate-700">Harga / kg (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_per_kg" id="harga_per_kg" value="{{ old('harga_per_kg') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div class="rounded-lg border border-brand-200 bg-brand-50 px-4 py-3">
                <p class="text-sm text-brand-800">Total Harga: <span id="totalPreview" class="font-semibold">Rp 0</span></p>
            </div>

            <div>
                <label for="dibayar" class="mb-1 block text-sm font-medium text-slate-700">Dibayar Sekarang (Rp)</label>
                <input type="number" step="0.01" min="0" name="dibayar" id="dibayar" value="{{ old('dibayar', 0) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Kosongkan / 0 bila belum dibayar (menjadi hutang ke petani).</p>
            </div>

            <div>
                <label for="foto_bukti" class="mb-1 block text-sm font-medium text-slate-700">Foto Bukti Pembayaran <span class="text-slate-400">(opsional)</span></label>
                <input type="file" name="foto_bukti" id="foto_bukti"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">
                <p class="mt-1 text-xs text-slate-400">Diisi bila membayar sekarang. jpg/jpeg/png/webp, maksimal 3 MB.</p>
            </div>

            <div>
                <label for="catatan" class="mb-1 block text-sm font-medium text-slate-700">Catatan</label>
                <textarea name="catatan" id="catatan" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('catatan') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="panen-add-modal" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    <script>
        (function () {
            const qty = document.getElementById('qty_kg');
            const harga = document.getElementById('harga_per_kg');
            const preview = document.getElementById('totalPreview');
            const dibayar = document.getElementById('dibayar');
            if (!qty || !harga || !preview) return;

            function formatRp(value) {
                return 'Rp ' + Math.round(value).toLocaleString('id-ID');
            }

            function update() {
                const total = (parseFloat(qty.value) || 0) * (parseFloat(harga.value) || 0);
                preview.textContent = formatRp(total);
                if (dibayar) dibayar.placeholder = formatRp(total);
            }

            [qty, harga].forEach(function (el) { el.addEventListener('input', update); });
            update();
        })();
    </script>
    @if ($errors->any())
        <script>window.openModal('panen-add-modal');</script>
    @endif
@endpush
