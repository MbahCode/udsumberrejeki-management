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
        <a href="{{ route('master.customer.create') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">+ Tambah Customer</a>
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
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('master.customer.show', $customer) }}" class="text-brand-600 hover:text-brand-800 mr-3">Detail</a>
                                <a href="{{ route('master.customer.edit', $customer) }}" class="text-amber-600 hover:text-amber-800 mr-3">Edit</a>
                                <form action="{{ route('master.customer.destroy', $customer) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus data customer {{ $customer->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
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
@endsection
