@props(['owner', 'action', 'title' => 'Bukti Transaksi'])

@php
    $jenisList = \App\Models\Attachment::JENIS;
    $attachments = $owner->attachments->keyBy('jenis');
    $isComplete = $attachments->count() === count($jenisList);
    $type = match (true) {
        $owner instanceof \App\Models\Sale => 'sale',
        $owner instanceof \App\Models\KrosokPurchase => 'purchase',
        $owner instanceof \App\Models\Payment => 'payment',
        default => null,
    };
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-base font-semibold text-slate-800">{{ $title }}</h3>
        @if ($isComplete)
            <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lengkap</span>
        @elseif ($attachments->isNotEmpty())
            <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Belum lengkap</span>
        @else
            <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-500">Belum ada bukti</span>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        @foreach ($jenisList as $jenis => $label)
            @php $attachment = $attachments->get($jenis); @endphp
            <div class="overflow-hidden rounded-xl border border-slate-200">
                @if ($attachment)
                    <a href="{{ $attachment->url }}" target="_blank" rel="noopener" class="block">
                        <img src="{{ $attachment->url }}" alt="{{ $label }}"
                            class="h-28 w-full bg-slate-50 object-cover transition hover:opacity-90">
                    </a>
                    <div class="space-y-1 p-2">
                        <p class="truncate text-xs font-medium text-slate-700" title="{{ $attachment->original_name }}">{{ $attachment->original_name }}</p>
                        <p class="text-[11px] text-slate-400">{{ $attachment->human_size }}</p>
                        <div class="flex items-center justify-between gap-2 pt-1">
                            <a href="{{ $attachment->url }}" target="_blank" rel="noopener"
                                class="text-[11px] font-medium text-brand-600 hover:text-brand-800">Lihat</a>
                            @if ($type)
                                <form action="{{ route('attachments.destroy', [$type, $owner->id, $jenis]) }}" method="POST"
                                    onsubmit="return confirm('Hapus {{ $label }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-medium text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="flex h-28 items-center justify-center bg-slate-50 text-xs text-slate-400">
                        Belum ada
                    </div>
                    <div class="p-2">
                        <p class="text-xs font-medium text-slate-600">{{ $label }}</p>
                        <p class="text-[11px] text-slate-400">Belum diunggah</p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="mt-4 border-t border-slate-100 pt-4">
        @csrf
        <x-bukti-input :existing="$owner" />
        <div class="mt-3 flex justify-end">
            <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Simpan Bukti
            </button>
        </div>
    </form>
</div>
