@props(['sale'])

@php
    $status = match ($sale->status_bayar) {
        'lunas' => ['label' => 'Lunas', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-100'],
        'sebagian' => ['label' => 'Sebagian', 'class' => 'bg-amber-50 text-amber-700 ring-amber-100'],
        default => ['label' => 'Belum lunas', 'class' => 'bg-rose-50 text-rose-700 ring-rose-100'],
    };
@endphp

<a href="{{ route('penjualan.show', $sale) }}" data-detail-open aria-haspopup="dialog"
    class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-3 shadow-sm transition duration-200 hover:border-brand-300 hover:shadow-md active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-sm shadow-emerald-500/20">
        <x-icon name="receipt" class="h-5 w-5" />
    </span>
    <span class="min-w-0 flex-1">
        <span class="block truncate text-sm font-semibold text-slate-800">{{ $sale->kode_invoice }}</span>
        <span class="block truncate text-xs text-slate-500">{{ $sale->customer?->nama ?? 'Pembeli umum' }}</span>
    </span>
    <span class="shrink-0 text-right">
        <span class="block whitespace-nowrap text-sm font-bold tabular-nums text-emerald-700">Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
        <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 {{ $status['class'] }}">{{ $status['label'] }}</span>
    </span>
</a>
