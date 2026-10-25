@extends('layouts.app')

@section('title', 'Produksi Garam')
@section('subtitle', 'Catat produksi harian garam kotak dan halus')

@section('actions')
    <a href="{{ route('krosok.produksi.create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Produksi</span>
    </a>
@endsection

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('krosok.produksi.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari kode batch / keterangan...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('krosok.produksi.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Krosok Dipakai</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalKrosok, 0, ',', '.') }} kg</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Garam Kotak</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalKotak, 0, ',', '.') }} pcs</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Garam Halus</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($totalHalus, 0, ',', '.') }} ball</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Produksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Kode Batch</th>
                        <th class="px-5 py-3 text-right">Krosok Dipakai</th>
                        <th class="px-5 py-3 text-right">Garam Kotak</th>
                        <th class="px-5 py-3 text-right">Garam Halus</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($productions as $production)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $production->tanggal_produksi?->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $production->kode_batch }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->total_kg_pakai, 0, ',', '.') }} kg</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->hasil_kotak_pcs, 0, ',', '.') }} pcs</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ number_format($production->hasil_halus_ball, 0, ',', '.') }} ball</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('krosok.produksi.show', $production) }}" class="text-brand-600 hover:text-brand-800">Detail</a>
                                    <a href="{{ route('krosok.produksi.edit', $production) }}" class="text-slate-600 hover:text-slate-800">Edit</a>
                                    <form action="{{ route('krosok.produksi.destroy', $production) }}" method="POST"
                                        onsubmit="return confirm('Hapus data produksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada data produksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $productions->links() }}
    </div>
    </div>
@endsection
