@extends('layouts.app')

@section('title', 'Edit Customer')
@section('subtitle', $customer->nama)

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('master.customer.update', $customer) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Customer</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $customer->kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $customer->nama) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">No HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $customer->no_hp) }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="tipe" class="block text-sm font-medium text-slate-700 mb-1">Tipe <span class="text-red-500">*</span></label>
                <select name="tipe" id="tipe" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="umum" @selected(old('tipe', $customer->tipe) === 'umum')>Umum</option>
                    <option value="agen" @selected(old('tipe', $customer->tipe) === 'agen')>Agen</option>
                    <option value="distributor" @selected(old('tipe', $customer->tipe) === 'distributor')>Distributor</option>
                </select>
            </div>

            <div>
                <label for="limit_utang" class="block text-sm font-medium text-slate-700 mb-1">Limit Utang (Rp) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0" name="limit_utang" id="limit_utang" value="{{ old('limit_utang', $customer->limit_utang) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">{{ old('alamat', $customer->alamat) }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="aktif" @selected(old('status', $customer->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $customer->status) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Update</button>
                <a href="{{ route('master.customer.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
