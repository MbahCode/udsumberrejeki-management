@extends('layouts.app')

@section('title', 'Edit Transaksi Kas')
@section('subtitle', 'Ubah transaksi keuangan manual')

@section('content')
    <div class="max-w-2xl">
        <form action="{{ route('keuangan.kas.update', $keuangan) }}" method="POST"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('partials.errors')

            <div>
                <label for="tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $keuangan->tanggal?->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div>
                <label for="tipe" class="mb-1 block text-sm font-medium text-slate-700">Jenis <span class="text-red-500">*</span></label>
                <select name="tipe" id="tipe" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="masuk" @selected(old('tipe', $keuangan->tipe) === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(old('tipe', $keuangan->tipe) === 'keluar')>Keluar</option>
                </select>
            </div>

            <div>
                <label for="jumlah" class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah', $keuangan->jumlah) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div>
                <label for="rekening" class="mb-1 block text-sm font-medium text-slate-700">Rekening <span class="text-red-500">*</span></label>
                <select name="rekening" id="rekening" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="kas" @selected(old('rekening', $keuangan->rekening) === 'kas')>Kas</option>
                    <option value="bank" @selected(old('rekening', $keuangan->rekening) === 'bank')>Bank</option>
                </select>
            </div>

            <div>
                <label for="keterangan" class="mb-1 block text-sm font-medium text-slate-700">Keterangan <span class="text-red-500">*</span></label>
                <textarea name="keterangan" id="keterangan" rows="2" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('keterangan', $keuangan->keterangan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Update</button>
                <a href="{{ route('keuangan.kas.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
