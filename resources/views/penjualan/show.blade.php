@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('subtitle', 'Rincian transaksi dan pembayaran')

@section('actions')
    <a href="{{ route('penjualan.cetak-nota', $sale) }}" target="_blank"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Cetak Nota</a>
    <a href="{{ route('penjualan.edit', $sale) }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit</a>
    <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan {{ $sale->kode_invoice }}?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50">Hapus</button>
    </form>
    <a href="{{ route('penjualan.index') }}"
        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kembali</a>
@endsection

@section('content')
    @include('partials.errors')
    @php $dpJumlah = (float) $sale->dp_jumlah; @endphp
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-base font-semibold text-slate-800">Invoice {{ $sale->kode_invoice }}</h3>
                    @if ($sale->status_bayar === 'lunas')
                        <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lunas</span>
                    @elseif ($sale->status_bayar === 'sebagian')
                        <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian</span>
                    @else
                        <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Belum Lunas</span>
                    @endif
                </div>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">Pembeli</dt>
                        <dd class="mt-1 text-slate-700">{{ $sale->customer?->nama ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">Tanggal</dt>
                        <dd class="mt-1 text-slate-700">{{ $sale->tanggal?->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">Jatuh Tempo</dt>
                        <dd class="mt-1 text-slate-700">{{ $sale->jatuh_tempo?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-slate-400">Dicatat oleh</dt>
                        <dd class="mt-1 text-slate-700">{{ $sale->user?->name ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full min-w-[28rem] text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-2 text-left">Produk</th>
                                <th class="px-4 py-2 text-right">Jumlah</th>
                                <th class="px-4 py-2 text-right">Harga</th>
                                <th class="px-4 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($sale->items as $item)
                                <tr>
                                    <td class="px-4 py-2 text-slate-700">{{ $item->product?->nama ?? '-' }}</td>
                                    <td class="px-4 py-2 text-right text-slate-700">{{ number_format($item->qty, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-right text-slate-700">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-right font-medium text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-bukti-panel :owner="$sale" :action="route('penjualan.bukti.store', $sale)" title="Bukti Transaksi Penjualan" />
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                <h3 class="mb-4 text-base font-semibold text-slate-800">Ringkasan</h3>
                <div class="space-y-3 text-sm">
                    @if ($sale->diskon > 0)
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Subtotal</span>
                            <span class="text-slate-800">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Diskon</span>
                            <span class="text-red-600">- Rp {{ number_format($sale->diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Total</span>
                        <span class="font-medium text-slate-800">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Terbayar</span>
                        <span class="text-green-700">Rp {{ number_format($sale->total - $sale->sisa_bayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-slate-500">Sisa</span>
                        <span class="font-semibold text-red-600">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @if ($sale->receivable && $sale->receivable->sisa > 0)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-base font-semibold text-slate-800">Pelunasan</h3>
                        <button type="button" id="togglePelunasan"
                            class="rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-medium text-brand-700 hover:bg-brand-100">
                            + Catat Pelunasan
                        </button>
                    </div>
                    <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2 text-sm">
                        <span class="text-slate-500">Sisa tagihan</span>
                        <span class="font-semibold text-red-600">Rp {{ number_format($sale->receivable->sisa, 0, ',', '.') }}</span>
                    </div>
                    <form id="pelunasanForm" action="{{ route('penjualan.bayar', $sale) }}" method="POST" enctype="multipart/form-data" class="mt-4 hidden space-y-3">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-500">Tanggal Bayar</label>
                            <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-500">Jumlah Bayar</label>
                            <input type="number" step="0.01" min="1" max="{{ $sale->receivable->sisa }}" name="jumlah_bayar"
                                value="{{ $sale->receivable->sisa }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-500">No Bukti</label>
                            <input type="text" name="no_bukti" maxlength="100" placeholder="Opsional"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-500">Metode</label>
                            <select name="metode" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>
                        <x-bukti-input prefix="pelunasan" />
                        <button type="submit" class="w-full rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Pembayaran</button>
                    </form>
                </div>
            @endif

            @if ($dpJumlah > 0 || ($sale->receivable && $sale->receivable->payments->isNotEmpty()))
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
                    <h3 class="mb-4 text-base font-semibold text-slate-800">Riwayat Pembayaran</h3>
                    <div class="space-y-3 text-sm">
                        @if ($dpJumlah > 0)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-700">{{ $sale->tanggal?->format('d/m/Y') }}</p>
                                    <p class="text-xs capitalize text-slate-400">{{ $sale->metode_bayar === 'transfer' ? 'transfer' : 'tunai' }} (DP awal)</p>
                                </div>
                                <span class="font-medium text-slate-800">Rp {{ number_format($dpJumlah, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @foreach ($sale->receivable?->payments ?? [] as $payment)
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-slate-700">{{ $payment->tanggal_bayar?->format('d/m/Y') }}</p>
                                    <p class="text-xs capitalize text-slate-400">{{ $payment->metode }}</p>
                                    <x-bukti-links :payment="$payment" />
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-medium text-slate-800">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</span>
                                    <form action="{{ route('utang-piutang.pembayaran.destroy', $payment) }}" method="POST" onsubmit="return confirm('Hapus pembayaran ini?')">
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
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const toggle = document.getElementById('togglePelunasan');
        const form = document.getElementById('pelunasanForm');
        if (toggle && form) {
            toggle.addEventListener('click', function () {
                form.classList.toggle('hidden');
                if (!form.classList.contains('hidden')) {
                    form.querySelector('input[name="jumlah_bayar"]')?.focus();
                }
            });
        }
    })();
</script>
@endpush
