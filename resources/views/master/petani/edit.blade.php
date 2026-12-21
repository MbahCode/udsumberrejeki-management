@extends('layouts.app')

@section('title', 'Edit Petani')
@section('subtitle', $petani->nama)

@section('content')
    @php $embedded = request()->boolean('embed'); @endphp
    <div class="{{ $embedded ? '' : 'max-w-2xl' }}">
        <form action="{{ route('master.petani.update', $petani) }}" method="POST" class="space-y-4 {{ $embedded ? '' : 'bg-white rounded-xl border border-slate-200 shadow-sm p-6' }}">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="edit_kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Petani</label>
                <input type="text" name="kode" id="edit_kode" value="{{ old('kode', $petani->kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="edit_nama" class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="edit_nama" value="{{ old('nama', $petani->nama) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="edit_no_hp" class="block text-sm font-medium text-slate-700 mb-1">No HP</label>
                <input type="text" name="no_hp" id="edit_no_hp" value="{{ old('no_hp', $petani->no_hp) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="edit_alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" id="edit_alamat" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">{{ old('alamat', $petani->alamat) }}</textarea>
            </div>

            <div>
                <label for="edit_status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="edit_status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="aktif" @selected(old('status', $petani->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $petani->status) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('master.petani.index') }}" data-edit-cancel
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                    <x-icon name="close" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
                    <x-icon name="check" class="h-4 w-4" />
                    <span>Update</span>
                </button>
            </div>
        </form>
    </div>
@endsection
