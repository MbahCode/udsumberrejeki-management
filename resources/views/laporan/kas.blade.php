@extends('layouts.app')

@section('title', 'Laporan Kas')
@section('subtitle', 'Saldo kas dan bank')

@section('content')
    <div class="flex items-center justify-end mb-4">
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700 print:hidden">Cetak</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-sm text-gray-500">Saldo Kas</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-sm text-gray-500">Saldo Bank</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">Rp {{ number_format($saldoBank, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-sm text-gray-500">Total</p>
            <p class="mt-2 text-2xl font-semibold text-teal-700">Rp {{ number_format($saldoTotal, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <a href="{{ route('keuangan.kas.index') }}" class="text-sm text-teal-600 hover:text-teal-800">Lihat detail transaksi kas &amp; bank &rarr;</a>
    </div>
@endsection
