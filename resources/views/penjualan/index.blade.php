@extends('layouts.app')

@section('title', 'Penjualan')
@section('subtitle', 'Catat penjualan garam dan pantau piutang')

@section('actions')
    <button type="button" data-modal-open="sale-add-modal"
        class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Penjualan</span>
    </button>
@endsection

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('penjualan.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari invoice / pembeli / produk...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <select name="status_bayar" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="lunas" @selected(request('status_bayar') === 'lunas')>Lunas</option>
                <option value="sebagian" @selected(request('status_bayar') === 'sebagian')>Sebagian</option>
                <option value="belum_lunas" @selected(request('status_bayar') === 'belum_lunas')>Belum Lunas</option>
            </select>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('penjualan.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Penjualan</p>
            <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Belum Lunas</p>
            <p class="mt-2 text-xl font-bold text-amber-600">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jumlah Transaksi</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($sales->total(), 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Penjualan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[52rem] text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Invoice</th>
                        <th class="px-5 py-3 text-left">Pembeli</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $sale->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-800">{{ $sale->kode_invoice }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $sale->customer?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                @if ($sale->status_bayar === 'lunas')
                                    <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lunas</span>
                                @elseif ($sale->status_bayar === 'sebagian')
                                    <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian</span>
                                @else
                                    <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('penjualan.show', $sale) }}" title="Detail" data-detail-open aria-haspopup="dialog"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('penjualan.cetak-nota', $sale) }}" target="_blank" rel="noopener" title="Cetak Nota"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100">
                                        <x-icon name="printer" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('penjualan.edit', $sale) }}" title="Edit" data-edit-open aria-haspopup="dialog"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('penjualan.destroy', $sale) }}" method="POST"
                                        data-confirm data-confirm-title="Hapus penjualan?" data-confirm-message="Invoice {{ $sale->kode_invoice }} beserta data pembayarannya akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sales->links() }}
    </div>
    </div>

    {{-- Modal Tambah Penjualan --}}
    <x-modal id="sale-add-modal" title="Tambah Penjualan" subtitle="Catat penjualan garam kotak atau halus beserta pembayarannya" size="lg">
        <form action="{{ route('penjualan.store') }}" method="POST" id="saleForm" class="space-y-5">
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
                    <label for="sale_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" id="sale_tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required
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

            <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-end">
                <button type="button" data-modal-close="sale-add-modal" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-sm text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Penjualan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
    (function () {
        // Auto-buka modal bila ada error validasi
        @if ($errors->any())
            window.openModal('sale-add-modal');
        @endif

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
