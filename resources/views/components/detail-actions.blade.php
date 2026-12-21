@props(['back', 'edit', 'destroy' => null, 'confirm' => 'Hapus data ini?', 'confirmTitle' => 'Yakin akan menghapus?'])

<div class="flex w-full flex-wrap items-center justify-between gap-2">
    <a href="{{ $back }}" data-detail-dismiss
        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
        <x-icon name="arrow-left" class="h-4 w-4" />
        <span>Kembali</span>
    </a>
    <div class="flex flex-wrap items-center gap-2">
        {{ $slot }}
        <a href="{{ $edit }}" data-edit-open aria-haspopup="dialog"
            class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-sm font-medium text-indigo-700 transition hover:bg-indigo-100">
            <x-icon name="pencil" class="h-4 w-4" />
            <span>Edit</span>
        </a>
        @if ($destroy)
            <form action="{{ $destroy }}" method="POST"
                data-confirm data-confirm-title="{{ $confirmTitle }}" data-confirm-message="{{ $confirm }}">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                    <x-icon name="trash" class="h-4 w-4" />
                    <span>Hapus</span>
                </button>
            </form>
        @endif
    </div>
</div>
