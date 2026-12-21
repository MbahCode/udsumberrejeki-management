@extends('layouts.app')

@section('title', 'Data Produk')
@section('subtitle', 'Kelola data produk jadi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('master.produk.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Kode / Nama'])
            <div>
                <label for="satuan" class="block text-xs font-medium text-slate-500 mb-1">Satuan</label>
                <select name="satuan" id="satuan"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="pcs" @selected(request('satuan') === 'pcs')>PCS</option>
                    <option value="ball" @selected(request('satuan') === 'ball')>Ball</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-medium text-slate-500 mb-1">Status</label>
                <select name="status" id="status"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Filter</button>
            <a href="{{ route('master.produk.index') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" data-modal-open="produk-add-modal" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">+ Tambah Produk</button>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Harga Jual</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Stok</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Min Stok</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($products as $produk)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-900">{{ $produk->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $produk->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-slate-600">{{ $produk->satuan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($produk->harga_jual_default, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right">
                                <span class="{{ $produk->current_stock <= $produk->min_stok ? 'text-red-600 font-semibold' : 'text-slate-800' }}">
                                    {{ number_format($produk->current_stock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-600">{{ number_format($produk->min_stok, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($produk->status === 'aktif')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('master.produk.show', $produk) }}" title="Detail" data-detail-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50"><x-icon name="eye" class="h-4 w-4" /></a>
                                    <a href="{{ route('master.produk.edit', $produk) }}" title="Edit" data-edit-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <form action="{{ route('master.produk.destroy', $produk) }}" method="POST" class="inline"
                                        data-confirm data-confirm-title="Hapus produk?" data-confirm-message="Data produk {{ $produk->nama }} akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->withQueryString()->links() }}
    </div>
    </div>

    <x-modal id="produk-add-modal" title="Tambah Produk" subtitle="Masukkan data produk jadi baru">
        <form action="{{ route('master.produk.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('partials.errors')

            <div>
                <label for="prod_kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Produk</label>
                <input type="text" name="kode" id="prod_kode" value="{{ old('kode', $kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="prod_nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="prod_nama" value="{{ old('nama') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="prod_satuan" class="block text-sm font-medium text-slate-700 mb-1">Satuan <span class="text-red-500">*</span></label>
                    <select name="satuan" id="prod_satuan" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="pcs" @selected(old('satuan', 'pcs') === 'pcs')>PCS</option>
                        <option value="ball" @selected(old('satuan') === 'ball')>Ball</option>
                    </select>
                </div>
                <div>
                    <label for="prod_harga" class="block text-sm font-medium text-slate-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="harga_jual_default" id="prod_harga" value="{{ old('harga_jual_default', 0) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="prod_min_stok" class="block text-sm font-medium text-slate-700 mb-1">Min Stok <span class="text-red-500">*</span></label>
                    <input type="number" min="0" name="min_stok" id="prod_min_stok" value="{{ old('min_stok', 0) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="prod_deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="prod_deskripsi" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label for="prod_status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="prod_status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="produk-add-modal" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>window.openModal('produk-add-modal');</script>
    @endif
@endpush
