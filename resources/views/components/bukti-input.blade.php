@props(['existing' => null, 'prefix' => null, 'jenis' => null])

@php
    $uid = $prefix ?? 'bukti_'.uniqid();
    $jenisList = $jenis ?: \App\Models\Attachment::JENIS;
@endphp

<div class="grid grid-cols-1 gap-3 {{ count($jenisList) > 1 ? 'sm:grid-cols-3' : '' }}">
    @foreach ($jenisList as $jenisKey => $label)
        @php $attachment = $existing?->attachment($jenisKey); @endphp
        <div data-proof-field @if ($attachment) data-proof-existing="1" @endif>
            <label for="{{ $uid }}_{{ $jenisKey }}" class="mb-1 block text-xs font-medium text-slate-500">{{ $label }}</label>

            @if ($attachment)
                <div class="mb-2 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 p-2">
                    <a href="{{ $attachment->url }}" target="_blank" rel="noopener" class="shrink-0">
                        <img src="{{ $attachment->url }}" alt="{{ $label }} tersimpan"
                            class="h-10 w-10 rounded-md border border-emerald-200 bg-white object-cover">
                    </a>
                    <div class="min-w-0">
                        <p class="flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                            <x-icon name="check" class="h-3.5 w-3.5 shrink-0" />
                            <span>Tersimpan</span>
                        </p>
                        <p class="truncate text-[10px] text-slate-500" title="{{ $attachment->original_name }}">{{ $attachment->original_name }}</p>
                    </div>
                </div>
            @endif

            <input type="file" name="{{ $jenisKey }}" id="{{ $uid }}_{{ $jenisKey }}" data-proof-input
                accept="image/jpeg,image/png,image/webp"
                class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">

            <div data-proof-feedback class="mt-2 hidden" aria-live="polite"></div>
        </div>
    @endforeach
</div>
<p class="mt-2 text-[11px] text-slate-400">
    Opsional &mdash; format jpg/jpeg/png/webp, maksimal 3 MB.
</p>
