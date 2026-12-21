@props(['owner', 'action', 'title' => 'Bukti Transaksi', 'jenis' => null])

@php
    $jenisList = $jenis
        ? array_intersect_key(\App\Models\Attachment::JENIS, array_flip((array) $jenis))
        : \App\Models\Attachment::JENIS;
    $attachments = $owner->attachments->keyBy('jenis');
    $isComplete = collect($jenisList)->every(fn ($k) => $attachments->has($k));
    $type = match (true) {
        $owner instanceof \App\Models\Sale => 'sale',
        $owner instanceof \App\Models\Payment => 'payment',
        default => null,
    };
    $single = count($jenisList) === 1;
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-base font-semibold text-slate-800">{{ $title }}</h3>
        @if ($isComplete)
            <span class="inline-flex items-center gap-1 rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">
                <x-icon name="check" class="h-3.5 w-3.5" />
                <span>Lengkap tersimpan</span>
            </span>
        @elseif ($attachments->only(array_keys($jenisList))->isNotEmpty())
            <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian tersimpan</span>
        @else
            <span class="rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-500">Belum ada bukti</span>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-3 {{ $single ? '' : 'sm:grid-cols-3' }}">
        @foreach ($jenisList as $jenisKey => $label)
            @php $attachment = $attachments->get($jenisKey); @endphp
            <div class="relative overflow-hidden rounded-xl border border-slate-200">
                @if ($attachment)
                    <span class="absolute left-2 top-2 z-10 inline-flex items-center gap-1 rounded-full bg-emerald-600/95 px-2 py-0.5 text-[10px] font-semibold text-white shadow-sm">
                        <x-icon name="check" class="h-3 w-3" />
                        <span>Tersimpan</span>
                    </span>
                    <a href="{{ $attachment->url }}" target="_blank" rel="noopener" class="block">
                        <img src="{{ $attachment->url }}" alt="{{ $label }}"
                            class="h-28 {{ $single ? 'w-full' : 'w-full' }} bg-slate-50 object-cover transition hover:opacity-90">
                    </a>
                    <div class="space-y-1 p-2">
                        <p class="truncate text-xs font-medium text-slate-700" title="{{ $attachment->original_name }}">{{ $attachment->original_name }}</p>
                        <p class="text-[11px] text-slate-400">{{ $attachment->human_size }}</p>
                        <div class="flex items-center justify-between gap-2 pt-1">
                            <a href="{{ $attachment->url }}" target="_blank" rel="noopener"
                                class="text-[11px] font-medium text-brand-600 hover:text-brand-800">Lihat</a>
                            @if ($type)
                                <form action="{{ route('attachments.destroy', [$type, $owner->id, $jenisKey]) }}" method="POST"
                                    data-confirm data-confirm-title="Hapus bukti?" data-confirm-message="Hapus {{ $label }}? Gambar ini tidak dapat dikembalikan.">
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
        <x-bukti-input :existing="$owner" :jenis="$jenisList" />
        <div class="mt-3 flex justify-end">
            <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                Simpan Bukti
            </button>
        </div>
    </form>
</div>
