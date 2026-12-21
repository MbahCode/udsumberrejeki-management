@props(['prefix' => null, 'label' => 'Foto Bukti', 'name' => 'bukti_bayar', 'existing' => null, 'existingJenis' => null, 'help' => null])

@php
    $uid = $prefix ?? 'bukti_'.uniqid();
    $attachment = $existing?->attachment($existingJenis ?? $name);
@endphp

<div data-proof-field @if ($attachment) data-proof-existing="1" @endif>
    <label for="{{ $uid }}_foto" class="mb-1 block text-xs font-medium text-slate-500">
        {{ $label }} <span class="text-slate-400">(opsional)</span>
    </label>

    @if ($attachment)
        <div class="mb-2 flex items-center gap-3 rounded-lg border border-emerald-200 bg-emerald-50 p-2">
            <a href="{{ $attachment->url }}" target="_blank" rel="noopener" class="shrink-0">
                <img src="{{ $attachment->url }}" alt="{{ $label }} tersimpan"
                    class="h-14 w-14 rounded-lg border border-emerald-200 bg-white object-cover">
            </a>
            <div class="min-w-0">
                <p class="flex items-center gap-1 text-xs font-semibold text-emerald-700">
                    <x-icon name="check" class="h-3.5 w-3.5 shrink-0" />
                    <span>Bukti tersimpan</span>
                </p>
                <p class="truncate text-[11px] text-slate-600" title="{{ $attachment->original_name }}">{{ $attachment->original_name }}</p>
                <p class="text-[10px] text-slate-400">Pilih foto baru untuk mengganti.</p>
            </div>
        </div>
    @endif

    <input type="file" name="{{ $name }}" id="{{ $uid }}_foto" data-proof-input
        accept="image/jpeg,image/png,image/webp"
        class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">

    <div data-proof-feedback class="mt-2 hidden" aria-live="polite"></div>
    <p class="mt-1 text-[11px] text-slate-400">{{ $help ?? 'jpg/jpeg/png/webp, maksimal 3 MB. Boleh dikosongkan.' }}</p>
</div>
