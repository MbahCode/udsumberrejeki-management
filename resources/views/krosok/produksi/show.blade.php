@extends('layouts.app')

@section('title', 'Detail Produksi')
@section('subtitle', 'Rincian batch produksi garam')

@section('actions')
    <x-detail-actions
        :back="route('krosok.produksi.index')"
        :edit="route('krosok.produksi.edit', $produksi)"
        :destroy="route('krosok.produksi.destroy', $produksi)"
        confirm="Hapus data produksi ini?" />
@endsection

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h3 class="mb-4 text-base font-semibold text-slate-800">Batch {{ $produksi->kode_batch }}</h3>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-400">Tanggal Produksi</dt>
                <dd class="mt-1 text-slate-700">{{ $produksi->tanggal_produksi?->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-400">Krosok Dipakai</dt>
                <dd class="mt-1 text-slate-700">{{ number_format($produksi->total_kg_pakai, 0, ',', '.') }} kg</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-400">Garam Kotak</dt>
                <dd class="mt-1 text-slate-700">{{ number_format($produksi->hasil_kotak_pcs, 0, ',', '.') }} pcs</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-400">Garam Halus</dt>
                <dd class="mt-1 text-slate-700">{{ number_format($produksi->hasil_halus_ball, 0, ',', '.') }} ball</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-400">Dicatat oleh</dt>
                <dd class="mt-1 text-slate-700">{{ $produksi->user?->name ?? '-' }}</dd>
            </div>
        </dl>
        @if ($produksi->keterangan)
            <div class="mt-4 border-t border-slate-100 pt-4">
                <dt class="text-xs uppercase tracking-wide text-slate-400">Keterangan</dt>
                <dd class="mt-1 text-sm text-slate-700">{{ $produksi->keterangan }}</dd>
            </div>
        @endif
    </div>
@endsection
