@extends('layouts.app')

@section('title', 'Stok Garam')
@section('subtitle', 'Pantau stok krosok, garam kotak, dan garam halus')

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('krosok.stok.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari keterangan / tipe...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('krosok.stok.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        {{-- Krosok --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Stok Krosok</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($stokKrosok, 0, ',', '.') }} <span class="text-base font-normal text-slate-400">kg</span></p>
                    <p class="mt-1 text-xs text-slate-500">
                        <span class="font-medium text-slate-700">{{ number_format($stokKrosok / 100, 2, ',', '.') }}</span> kuintal &middot;
                        <span class="font-medium text-slate-700">{{ number_format($stokKrosok / 1000, 3, ',', '.') }}</span> ton
                    </p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="archive" class="h-5 w-5" />
                </span>
            </div>
        </div>

        {{-- Kotak --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $kotak->nama }}</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($stokKotak, 0, ',', '.') }} <span class="text-base font-normal text-slate-400">pcs</span></p>
                    <p class="mt-1 text-xs text-slate-400">Siap dijual per kotak</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <x-icon name="cube" class="h-5 w-5" />
                </span>
            </div>
        </div>

        {{-- Halus --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $halus->nama }}</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">{{ number_format($stokHalus, 0, ',', '.') }} <span class="text-base font-normal text-slate-400">ball</span></p>
                    <p class="mt-1 text-xs text-slate-400">Siap dijual per ball</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="droplet" class="h-5 w-5" />
                </span>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Pergerakan Stok Krosok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-center">Tipe</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-right">Masuk (kg)</th>
                        <th class="px-5 py-3 text-right">Keluar (kg)</th>
                        <th class="px-5 py-3 text-right">Saldo (kg)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($movements as $movement)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $movement->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                @if ($movement->tipe === 'masuk')
                                    <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Masuk</span>
                                @else
                                    <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Keluar</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-700">{{ $movement->keterangan }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ $movement->qty_kg_masuk > 0 ? number_format($movement->qty_kg_masuk, 0, ',', '.') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">{{ $movement->qty_kg_keluar > 0 ? number_format($movement->qty_kg_keluar, 0, ',', '.') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-slate-800">{{ number_format($movement->saldo_kg, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada pergerakan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $movements->links() }}
    </div>
    </div>
@endsection
