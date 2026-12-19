@extends('layouts.app')

@section('title', 'Detail Panen')
@section('subtitle', 'Rincian data panen garam krosok')

@section('actions')
    <a href="{{ route('krosok.panen.edit', $panen) }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit</a>
    <form action="{{ route('krosok.panen.destroy', $panen) }}" method="POST" data-confirm data-confirm-message="Hapus data panen ini?">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50">Hapus</button>
    </form>
    <a href="{{ route('krosok.panen.index') }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h3 class="mb-4 text-base font-semibold text-slate-800">Informasi Panen</h3>
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Petani</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $panen->petani?->nama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Tanggal</dt>
                    <dd class="mt-1 text-slate-700">{{ $panen->tanggal?->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Berat</dt>
                    <dd class="mt-1 text-slate-700">{{ number_format($panen->qty_kg, 0, ',', '.') }} kg</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Harga / kg</dt>
                    <dd class="mt-1 text-slate-700">Rp {{ number_format($panen->harga_per_kg, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Total Harga</dt>
                    <dd class="mt-1 font-semibold text-slate-800">Rp {{ number_format($panen->total_harga, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Dicatat oleh</dt>
                    <dd class="mt-1 text-slate-700">{{ $panen->user?->name ?? '-' }}</dd>
                </div>
            </dl>
            @if ($panen->catatan)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <dt class="text-xs uppercase tracking-wide text-slate-400">Catatan</dt>
                    <dd class="mt-1 text-sm text-slate-700">{{ $panen->catatan }}</dd>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Status Pembayaran</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Total</span>
                        <span class="font-medium text-slate-800">Rp {{ number_format($panen->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Terbayar</span>
                        <span class="text-green-700">Rp {{ number_format($panen->terbayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-slate-500">Sisa</span>
                        <span class="font-semibold text-red-600">Rp {{ number_format($panen->sisa_bayar, 0, ',', '.') }}</span>
                    </div>
                    @if ($panen->attachment('bukti_bayar'))
                        <div class="border-t border-slate-100 pt-3">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Foto Bukti Pembayaran</p>
                            <a href="{{ $panen->attachmentUrl('bukti_bayar') }}" target="_blank" rel="noopener">
                                <img src="{{ $panen->attachmentUrl('bukti_bayar') }}" alt="Foto bukti pembayaran panen"
                                    class="h-32 w-32 rounded-xl border border-slate-200 object-cover transition hover:opacity-90">
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            @if ($panen->payable && $panen->payable->payments->isNotEmpty())
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-semibold text-slate-800">Riwayat Pembayaran</h3>
                    <div class="space-y-3">
                        @foreach ($panen->payable->payments as $payment)
                            <div class="flex items-center justify-between text-sm">
                                <div>
                                    <p class="text-slate-700">{{ $payment->tanggal_bayar?->format('d/m/Y') }}</p>
                                    <p class="text-xs capitalize text-slate-400">{{ $payment->metode }}</p>
                                    <x-bukti-links :payment="$payment" />
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-medium text-slate-800">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</span>
                                    <form action="{{ route('utang-piutang.pembayaran.destroy', $payment) }}" method="POST" data-confirm data-confirm-message="Hapus pembayaran ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <a href="{{ route('utang-piutang.index') }}"
                class="block rounded-2xl border border-slate-200 bg-white p-4 text-center text-sm font-medium text-brand-600 shadow-sm hover:text-brand-700">
                Kelola pembayaran di Utang & Piutang
            </a>
        </div>
    </div>
@endsection
