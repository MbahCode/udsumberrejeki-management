@extends('layouts.app')

@section('title', 'Data Supplier')
@section('subtitle', 'Kelola data supplier garam krosok')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('master.supplier.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Kode / Nama / Kontak'])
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
            <a href="{{ route('master.supplier.index') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" data-modal-open="supplier-add-modal" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">+ Tambah Supplier</button>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">NPWP</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($suppliers as $supplier)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-900">{{ $supplier->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $supplier->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $supplier->kontak ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $supplier->npwp ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($supplier->status === 'aktif')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('master.supplier.show', $supplier) }}" title="Detail" data-detail-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50"><x-icon name="eye" class="h-4 w-4" /></a>
                                    <a href="{{ route('master.supplier.edit', $supplier) }}" title="Edit" data-edit-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <form action="{{ route('master.supplier.destroy', $supplier) }}" method="POST" class="inline"
                                        data-confirm data-confirm-title="Hapus supplier?" data-confirm-message="Data supplier {{ $supplier->nama }} akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $suppliers->withQueryString()->links() }}
    </div>
    </div>

    <x-modal id="supplier-add-modal" title="Tambah Supplier" subtitle="Masukkan data supplier baru">
        <form action="{{ route('master.supplier.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('partials.errors')

            <div>
                <label for="sup_kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Supplier</label>
                <input type="text" name="kode" id="sup_kode" value="{{ old('kode', $kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="sup_nama" class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="sup_nama" value="{{ old('nama') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="sup_kontak" class="block text-sm font-medium text-slate-700 mb-1">Kontak</label>
                    <input type="text" name="kontak" id="sup_kontak" value="{{ old('kontak') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="sup_npwp" class="block text-sm font-medium text-slate-700 mb-1">NPWP</label>
                    <input type="text" name="npwp" id="sup_npwp" value="{{ old('npwp') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="sup_alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" id="sup_alamat" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('alamat') }}</textarea>
            </div>

            <div>
                <label for="sup_status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="sup_status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="supplier-add-modal" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>window.openModal('supplier-add-modal');</script>
    @endif
@endpush
