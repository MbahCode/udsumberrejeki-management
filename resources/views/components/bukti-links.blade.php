@props(['payment'])

@php
    $links = [
        'Nota' => $payment->bukti_nota_url,
        'Bayar' => $payment->bukti_bayar_url,
        'Transfer' => $payment->screenshot_transfer_url,
    ];
    $links = array_filter($links);
@endphp

@if ($links !== [])
    <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px]">
        @foreach ($links as $label => $url)
            <a href="{{ $url }}" target="_blank" rel="noopener"
                class="rounded border border-brand-200 bg-brand-50 px-1.5 py-0.5 font-medium text-brand-700 hover:bg-brand-100">
                {{ $label }}
            </a>
        @endforeach
    </div>
@endif
