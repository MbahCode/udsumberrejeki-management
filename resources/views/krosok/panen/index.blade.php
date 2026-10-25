@extends('layouts.app')

@section('title', 'Panen Garam Krosok')
@section('subtitle', 'Catat dan pantau panen garam krosok dari petani')

@section('actions')
    <a href="{{ route('krosok.panen.create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Panen</span>
    </a>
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
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('krosok.panen.show', $harvest) }}" class="text-brand-600 hover:text-brand-800">Detail</a>
                                    <a href="{{ route('krosok.panen.edit', $harvest) }}" class="text-slate-600 hover:text-slate-800">Edit</a>
                                    <form action="{{ route('krosok.panen.destroy', $harvest) }}" method="POST"
                                        onsubmit="return confirm('Hapus data panen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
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
@endsection
