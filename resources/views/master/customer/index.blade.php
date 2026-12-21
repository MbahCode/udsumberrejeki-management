@extends('layouts.app')

@section('title', 'Data Customer')
@section('subtitle', 'Kelola data customer / pembeli')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('master.customer.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Kode / Nama / No HP'])
            <div>
                <label for="tipe" class="block text-xs font-medium text-slate-500 mb-1">Tipe</label>
                <select name="tipe" id="tipe"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="umum" @selected(request('tipe') === 'umum')>Umum</option>
                    <option value="agen" @selected(request('tipe') === 'agen')>Agen</option>
                    <option value="distributor" @selected(request('tipe') === 'distributor')>Distributor</option>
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
            <a href="{{ route('master.customer.index') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" data-modal-open="customer-add-modal" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">+ Tambah Customer</button>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">No HP</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Limit Utang</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-900">{{ $customer->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $customer->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $customer->no_hp ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600 capitalize">{{ $customer->tipe }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($customer->limit_utang, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($customer->status === 'aktif')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('master.customer.show', $customer) }}" title="Detail" data-detail-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-600 transition hover:bg-brand-50"><x-icon name="eye" class="h-4 w-4" /></a>
                                    <a href="{{ route('master.customer.edit', $customer) }}" title="Edit" data-edit-open aria-haspopup="dialog" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <form action="{{ route('master.customer.destroy', $customer) }}" method="POST" class="inline"
                                        data-confirm data-confirm-title="Hapus customer?" data-confirm-message="Data customer {{ $customer->nama }} akan dihapus. Lanjutkan?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data customer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $customers->withQueryString()->links() }}
    </div>
    </div>

    <x-modal id="customer-add-modal" title="Tambah Customer" subtitle="Masukkan data customer baru">
        <form action="{{ route('master.customer.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('partials.errors')

            <div>
                <label for="cust_kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Customer</label>
                <input type="text" name="kode" id="cust_kode" value="{{ old('kode', $kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="cust_nama" class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="cust_nama" value="{{ old('nama') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cust_no_hp" class="block text-sm font-medium text-slate-700 mb-1">No HP</label>
                    <input type="text" name="no_hp" id="cust_no_hp" value="{{ old('no_hp') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="cust_tipe" class="block text-sm font-medium text-slate-700 mb-1">Tipe <span class="text-red-500">*</span></label>
                    <select name="tipe" id="cust_tipe" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="umum" @selected(old('tipe', 'umum') === 'umum')>Umum</option>
                        <option value="agen" @selected(old('tipe') === 'agen')>Agen</option>
                        <option value="distributor" @selected(old('tipe') === 'distributor')>Distributor</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cust_limit_utang" class="block text-sm font-medium text-slate-700 mb-1">Limit Utang (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="limit_utang" id="cust_limit_utang" value="{{ old('limit_utang', 0) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label for="cust_status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="cust_status" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="cust_alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" id="cust_alamat" rows="2"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('alamat') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="customer-add-modal" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Simpan</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>window.openModal('customer-add-modal');</script>
    @endif
@endpush
