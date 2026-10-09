@extends('layouts.app')

@section('title', 'Data Petani')
@section('subtitle', 'Kelola data petani garam krosok')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('master.petani.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Kode / Nama / No HP'])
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
            <a href="{{ route('master.petani.index') }}" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700">Reset</a>
        </form>
        <a href="{{ route('master.petani.create') }}" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">+ Tambah Petani</a>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No HP</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($petanis as $petani)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $petani->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $petani->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $petani->no_hp ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">{{ $petani->alamat ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($petani->status === 'aktif')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('master.petani.show', $petani) }}" class="text-teal-600 hover:text-teal-800 mr-3">Detail</a>
                                <a href="{{ route('master.petani.edit', $petani) }}" class="text-amber-600 hover:text-amber-800 mr-3">Edit</a>
                                <form action="{{ route('master.petani.destroy', $petani) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus data petani {{ $petani->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">Belum ada data petani.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $petanis->withQueryString()->links() }}
    </div>
    </div>
@endsection
