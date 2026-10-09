@extends('layouts.app')

@section('title', 'Data Produk')
@section('subtitle', 'Kelola data produk jadi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('master.produk.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Kode / Nama'])
            <div>
                <label for="satuan" class="block text-xs font-medium text-gray-500 mb-1">Satuan</label>
                <select name="satuan" id="satuan"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="pcs" @selected(request('satuan') === 'pcs')>PCS</option>
                    <option value="ball" @selected(request('satuan') === 'ball')>Ball</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" id="status"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Filter</button>
            <a href="{{ route('master.produk.index') }}" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700">Reset</a>
        </form>
        <a href="{{ route('master.produk.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Produk</a>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stok</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($products as $produk)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $produk->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $produk->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-600">{{ $produk->satuan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-gray-800">Rp {{ number_format($produk->harga_jual_default, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right">
                                <span class="{{ $produk->current_stock <= $produk->min_stok ? 'text-red-600 font-semibold' : 'text-gray-800' }}">
                                    {{ number_format($produk->current_stock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-gray-600">{{ number_format($produk->min_stok, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($produk->status === 'aktif')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('master.produk.show', $produk) }}" class="text-teal-600 hover:text-teal-800 mr-3">Detail</a>
                                <a href="{{ route('master.produk.edit', $produk) }}" class="text-amber-600 hover:text-amber-800 mr-3">Edit</a>
                                <form action="{{ route('master.produk.destroy', $produk) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus data produk {{ $produk->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada data produk.</td>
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
@endsection
