@extends('layouts.app')

@section('title', 'Edit Produk')
@section('subtitle', $produk->nama)

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('master.produk.update', $produk) }}" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="kode" class="block text-sm font-medium text-slate-700 mb-1">Kode Produk</label>
                <input type="text" name="kode" id="kode" value="{{ old('kode', $produk->kode) }}" readonly
                    class="w-full rounded-lg border border-slate-300 bg-slate-100 px-3 py-2 text-sm text-slate-600 focus:outline-none">
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $produk->nama) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="satuan" class="block text-sm font-medium text-slate-700 mb-1">Satuan <span class="text-red-500">*</span></label>
                <select name="satuan" id="satuan" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="pcs" @selected(old('satuan', $produk->satuan) === 'pcs')>PCS</option>
                    <option value="ball" @selected(old('satuan', $produk->satuan) === 'ball')>Ball</option>
                </select>
            </div>

            <div>
                <label for="harga_jual_default" class="block text-sm font-medium text-slate-700 mb-1">Harga Jual Default (Rp) <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="0" name="harga_jual_default" id="harga_jual_default" value="{{ old('harga_jual_default', $produk->harga_jual_default) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="min_stok" class="block text-sm font-medium text-slate-700 mb-1">Minimal Stok <span class="text-red-500">*</span></label>
                <input type="number" min="0" name="min_stok" id="min_stok" value="{{ old('min_stok', $produk->min_stok) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select name="status" id="status" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="aktif" @selected(old('status', $produk->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $produk->status) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Update</button>
                <a href="{{ route('master.produk.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
