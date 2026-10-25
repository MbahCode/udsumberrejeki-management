@extends('layouts.app')

@section('title', 'Detail Pembelian')
@section('subtitle', 'Pembelian ' . ($pembelian->supplier?->nama ?? '-') . ' - ' . $pembelian->tanggal?->format('d/m/Y'))

@section('content')
    @include('partials.errors')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('krosok.pembelian.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke daftar pembelian</a>
        <div class="flex gap-2">
            <a href="{{ route('krosok.pembelian.edit', $pembelian) }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">Edit</a>
            <form action="{{ route('krosok.pembelian.destroy', $pembelian) }}" method="POST" onsubmit="return confirm('Hapus data pembelian ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-white border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Pembelian</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Supplier</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->supplier?->nama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tanggal</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->tanggal?->format('d/m/Y') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">No Nota</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->no_nota ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Qty</dt>
                    <dd class="font-medium text-slate-900">{{ number_format($pembelian->qty_kg, 2, ',', '.') }} kg / {{ number_format($pembelian->qty_zak, 0, ',', '.') }} zak</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Harga / kg</dt>
                    <dd class="font-medium text-slate-900">Rp {{ number_format($pembelian->harga_per_kg, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Total Harga</dt>
                    <dd class="font-semibold text-slate-900">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Metode Bayar</dt>
                    <dd class="font-medium text-slate-900 capitalize">{{ $pembelian->metode_bayar }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Jatuh Tempo</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->jatuh_tempo?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Sisa Bayar</dt>
                    <dd class="font-medium text-slate-900">Rp {{ number_format($pembelian->sisa_bayar, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status Bayar</dt>
                    <dd>
                        @if ($pembelian->status_bayar === 'lunas')
                            <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Lunas</span>
                        @elseif ($pembelian->status_bayar === 'sebagian')
                            <span class="px-2 py-1 text-xs font-medium text-amber-700 bg-amber-100 rounded">Sebagian</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Belum Dibayar</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-slate-500">Dicatat oleh</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->user?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Catatan</dt>
                    <dd class="font-medium text-slate-900">{{ $pembelian->catatan ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm lg:col-span-2">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-slate-800">Riwayat Pembayaran Hutang</h3>
                <a href="{{ route('keuangan.hutang.index') }}" class="text-sm text-brand-600 hover:text-brand-800">Kelola Hutang</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Metode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">No Bukti</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse (optional($pembelian->payable)->payments ?? collect() as $payment)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-800">{{ $payment->tanggal_bayar?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-sm text-slate-600 capitalize">{{ $payment->metode }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600">
                                    {{ $payment->no_bukti ?: '-' }}
                                    <x-bukti-links :payment="$payment" />
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <form action="{{ route('utang-piutang.pembayaran.destroy', $payment) }}" method="POST" onsubmit="return confirm('Hapus pembayaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <x-bukti-panel :owner="$pembelian" :action="route('krosok.pembelian.bukti.store', $pembelian)" title="Bukti Transaksi Pembelian" />
    </div>
@endsection
