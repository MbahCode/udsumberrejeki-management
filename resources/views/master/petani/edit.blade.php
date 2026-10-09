@extends('layouts.app')

@section('title', 'Edit Petani')
@section('subtitle', $petani->nama)

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('master.petani.update', $petani) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode Petani</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $petani->kode) }}" readonly
                    class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-600 focus:outline-none">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $petani->nama) }}" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $petani->no_hp) }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">{{ old('alamat', $petani->alamat) }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
                    <option value="aktif" @selected(old('status', $petani->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $petani->status) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700">Update</button>
                <a href="{{ route('master.petani.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
