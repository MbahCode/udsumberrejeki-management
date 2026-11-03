@props(['prefix' => null, 'label' => 'Foto Bukti', 'name' => 'bukti_bayar'])

@php $uid = $prefix ?? 'bukti_'.uniqid(); @endphp

<div>
    <label for="{{ $uid }}_foto" class="mb-1 block text-xs font-medium text-slate-500">{{ $label }} <span class="text-slate-400">(opsional)</span></label>
    <input type="file" name="{{ $name }}" id="{{ $uid }}_foto"
        accept="image/jpeg,image/png,image/webp"
        class="block w-full cursor-pointer rounded-lg border border-slate-300 bg-white text-xs text-slate-500 file:mr-2 file:cursor-pointer file:rounded-l-lg file:border-0 file:bg-brand-50 file:px-2.5 file:py-1.5 file:text-xs file:font-medium file:text-brand-700 hover:file:bg-brand-100">
    <p class="mt-1 text-[11px] text-slate-400">jpg/jpeg/png/webp, maksimal 3 MB. Boleh dikosongkan.</p>
</div>
