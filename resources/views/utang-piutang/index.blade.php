@extends('layouts.app')

@section('title', 'Utang & Piutang')
@section('subtitle', 'Kelola tagihan yang belum dibayar dan catat pelunasan')

@section('content')
    @include('partials.errors')
    <form method="GET" action="{{ route('utang-piutang.index') }}" data-live-search
        class="mb-5 flex flex-wrap items-center gap-3">
        @include('partials.search-input', ['placeholder' => 'Cari nama pembeli/petani/supplier atau invoice...'])
    </form>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Piutang (Belum Dibayar)</p>
                    <p class="mt-2 text-2xl font-bold text-amber-600">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $receivables->total() }} tagihan dari pembeli</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="arrow-down" class="h-5 w-5" />
                </span>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Hutang (Belum Dibayar)</p>
                    <p class="mt-2 text-2xl font-bold text-red-600">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $payables->total() }} tagihan ke petani/supplier</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <x-icon name="arrow-up" class="h-5 w-5" />
                </span>
            </div>
        </div>
    </div>

    {{-- Piutang --}}
    <div class="mb-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Piutang Pembeli</h3>
            <p class="text-xs text-slate-400">Tagihan penjualan yang belum lunas</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Invoice</th>
                        <th class="px-5 py-3 text-left">Pembeli</th>
                        <th class="px-5 py-3 text-left">Jatuh Tempo</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($receivables as $receivable)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-800">{{ $receivable->sale?->kode_invoice ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $receivable->customer?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $receivable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($receivable->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-amber-600">Rp {{ number_format($receivable->sisa, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <button type="button" class="bayar-toggle text-brand-600 hover:text-brand-800" data-target="piutang-{{ $receivable->id }}">Bayar</button>
                                    @if ($receivable->payments->isNotEmpty())
                                        <button type="button" class="bayar-toggle text-slate-500 hover:text-slate-700" data-target="piutang-riwayat-{{ $receivable->id }}">Riwayat ({{ $receivable->payments->count() }})</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr id="piutang-{{ $receivable->id }}" class="hidden bg-slate-50">
                            <td colspan="6" class="px-5 py-4">
                                <form action="{{ route('utang-piutang.piutang.bayar', $receivable) }}" method="POST" enctype="multipart/form-data"
                                    class="grid grid-cols-1 items-end gap-3 md:grid-cols-6">
                                    @csrf
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">Tanggal Bayar</label>
                                        <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" required
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">Jumlah Bayar</label>
                                        <input type="number" step="0.01" min="1" max="{{ $receivable->sisa }}" name="jumlah_bayar" value="{{ $receivable->sisa }}" required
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
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">No Bukti</label>
                                        <input type="text" name="no_bukti"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                    </div>
                                    <div class="md:col-span-6">
                                        <x-bukti-input prefix="piutang_bayar_{{ $receivable->id }}" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Simpan Pembayaran</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @if ($receivable->payments->isNotEmpty())
                            <tr id="piutang-riwayat-{{ $receivable->id }}" class="hidden bg-slate-50">
                                <td colspan="6" class="px-5 py-4">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Riwayat Pembayaran</p>
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($receivable->payments as $payment)
                                            <div class="flex items-center justify-between py-2 text-sm">
                                                <div>
                                                    <p class="text-slate-700">{{ $payment->tanggal_bayar?->format('d/m/Y') }}</p>
                                                    <p class="text-xs capitalize text-slate-400">{{ $payment->metode }}{{ $payment->no_bukti ? ' · '.$payment->no_bukti : '' }}</p>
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
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada piutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $receivables->links() }}
    </div>

    {{-- Hutang --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Hutang ke Petani / Supplier</h3>
            <p class="text-xs text-slate-400">Tagihan pembelian yang belum lunas</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Pihak</th>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Jatuh Tempo</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payables as $payable)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-800">{{ $payable->pihak?->nama ?? '-' }}</p>
                                <p class="text-xs capitalize text-slate-400">{{ $payable->pihak_type }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $payable->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $payable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($payable->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-red-600">Rp {{ number_format($payable->sisa, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <button type="button" class="bayar-toggle text-brand-600 hover:text-brand-800" data-target="hutang-{{ $payable->id }}">Bayar</button>
                                    @if ($payable->payments->isNotEmpty())
                                        <button type="button" class="bayar-toggle text-slate-500 hover:text-slate-700" data-target="hutang-riwayat-{{ $payable->id }}">Riwayat ({{ $payable->payments->count() }})</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr id="hutang-{{ $payable->id }}" class="hidden bg-slate-50">
                            <td colspan="6" class="px-5 py-4">
                                <form action="{{ route('utang-piutang.hutang.bayar', $payable) }}" method="POST" enctype="multipart/form-data"
                                    class="grid grid-cols-1 items-end gap-3 md:grid-cols-6">
                                    @csrf
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">Tanggal Bayar</label>
                                        <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" required
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">Jumlah Bayar</label>
                                        <input type="number" step="0.01" min="1" max="{{ $payable->sisa }}" name="jumlah_bayar" value="{{ $payable->sisa }}" required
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
                                    <div>
                                        <label class="mb-1 block text-xs font-medium text-slate-500">No Bukti</label>
                                        <input type="text" name="no_bukti"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                    </div>
                                    <div class="md:col-span-6">
                                        <x-bukti-input prefix="hutang_bayar_{{ $payable->id }}" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <button type="submit" class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">Simpan Pembayaran</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @if ($payable->payments->isNotEmpty())
                            <tr id="hutang-riwayat-{{ $payable->id }}" class="hidden bg-slate-50">
                                <td colspan="6" class="px-5 py-4">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Riwayat Pembayaran</p>
                                    <div class="divide-y divide-slate-100">
                                        @foreach ($payable->payments as $payment)
                                            <div class="flex items-center justify-between py-2 text-sm">
                                                <div>
                                                    <p class="text-slate-700">{{ $payment->tanggal_bayar?->format('d/m/Y') }}</p>
                                                    <p class="text-xs capitalize text-slate-400">{{ $payment->metode }}{{ $payment->no_bukti ? ' · '.$payment->no_bukti : '' }}</p>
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
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada hutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $payables->links() }}
    </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.bayar-toggle');
        if (!btn) return;
        const row = document.getElementById(btn.dataset.target);
        if (row) {
            row.classList.toggle('hidden');
        }
    });
</script>
@endpush
