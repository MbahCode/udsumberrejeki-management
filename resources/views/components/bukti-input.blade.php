@props(['existing' => null, 'prefix' => null])

@php
    $uid = $prefix ?? 'bukti_'.uniqid();
    $jenisList = \App\Models\Attachment::JENIS;
@endphp

<div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
    @foreach ($jenisList as $jenis => $label)
        <div>
            <label for="{{ $uid }}_{{ $jenis }}" class="mb-1 block text-xs font-medium text-slate-500">{{ $label }}</label>
            <input type="file" name="{{ $jenis }}" id="{{ $uid }}_{{ $jenis }}"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">
            @if ($existing?->hasAttachment($jenis))
                <p class="mt-1 text-[11px] text-green-600">Sudah ada &mdash; unggah untuk mengganti.</p>
            @endif
        </div>
    @endforeach
</div>
<p class="mt-2 text-[11px] text-slate-400">
    Opsional. Jika mengunggah bukti, ketiga berkas wajib lengkap. Format jpg/jpeg/png/webp, maksimal 3 MB per berkas.
</p>
