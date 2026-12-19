@extends('layouts.app')

@section('title', 'Detail Produksi')
@section('subtitle', 'Rincian batch produksi garam')

@section('actions')
    <a href="{{ route('krosok.produksi.edit', $produksi) }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit</a>
    <form action="{{ route('krosok.produksi.destroy', $produksi) }}" method="POST" data-confirm data-confirm-message="Hapus data produksi ini?">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50">Hapus</button>
    </form>
    <a href="{{ route('krosok.produksi.index') }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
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
