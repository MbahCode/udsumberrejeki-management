@extends('layouts.app')

@section('title', 'Keuangan')
@section('subtitle', 'Buku kas, saldo, dan transaksi keuangan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('keuangan.kas.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari keterangan / kategori...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <select name="rekening" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <option value="">Semua Rekening</option>
                <option value="kas" @selected(request('rekening') === 'kas')>Kas</option>
                <option value="bank" @selected(request('rekening') === 'bank')>Bank</option>
            </select>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('keuangan.kas.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
        <button type="button" data-modal-open="kas-add-modal"
            class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-700">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Catat Transaksi</span>
        </button>
    </div>

    <div id="table-container">

            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Saldo Kas</p>
                    <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Saldo Bank</p>
                    <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($saldoBank, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Masuk</p>
                    <p class="mt-2 text-xl font-bold text-green-600">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Keluar</p>
                    <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Keterangan</th>
                                <th class="px-4 py-3 text-center">Rekening</th>
                                <th class="px-4 py-3 text-right">Masuk</th>
                                <th class="px-4 py-3 text-right">Keluar</th>
                                <th class="px-4 py-3 text-right">Saldo</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($transactions as $transaction)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $transaction->tanggal?->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $transaction->keterangan }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center capitalize text-slate-500">{{ $transaction->rekening }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-green-700">{{ $transaction->tipe === 'masuk' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-red-600">{{ $transaction->tipe === 'keluar' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-medium text-slate-800">Rp {{ number_format($transaction->saldo_running, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        @if ($transaction->sumber_ref === null)
                                            <div class="flex items-center justify-end gap-1">
                                                <button type="button" data-modal-open="kas-edit-{{ $transaction->id }}" title="Edit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-indigo-600 transition hover:bg-indigo-50"><x-icon name="pencil" class="h-4 w-4" /></button>
                                                <form action="{{ route('keuangan.kas.destroy', $transaction) }}" method="POST" data-confirm data-confirm-title="Hapus transaksi?" data-confirm-message="Transaksi ini akan dihapus. Lanjutkan?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 transition hover:bg-red-50"><x-icon name="trash" class="h-4 w-4" /></button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-300">otomatis</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $transactions->links() }}
    </div>
    </div>

    @foreach ($transactions as $transaction)
        @if ($transaction->sumber_ref === null)
            <x-modal id="kas-edit-{{ $transaction->id }}" title="Edit Transaksi" subtitle="Ubah transaksi kas/bank">
                <form action="{{ route('keuangan.kas.update', $transaction) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    @include('partials.errors', ['bag' => 'kasEdit'.$transaction->id])
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $transaction->tanggal?->format('Y-m-d')) }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Jenis <span class="text-red-500">*</span></label>
                            <select name="tipe" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                <option value="masuk" @selected(old('tipe', $transaction->tipe) === 'masuk')>Masuk</option>
                                <option value="keluar" @selected(old('tipe', $transaction->tipe) === 'keluar')>Keluar</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700">Rekening <span class="text-red-500">*</span></label>
                            <select name="rekening" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                                <option value="kas" @selected(old('rekening', $transaction->rekening) === 'kas')>Kas</option>
                                <option value="bank" @selected(old('rekening', $transaction->rekening) === 'bank')>Bank</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" min="1" name="jumlah" value="{{ old('jumlah', $transaction->jumlah) }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Keterangan <span class="text-red-500">*</span></label>
                        <textarea name="keterangan" rows="2" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('keterangan', $transaction->keterangan) }}</textarea>
                    </div>
                    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <button type="button" data-modal-close="kas-edit-{{ $transaction->id }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Perubahan</button>
                    </div>
                </form>
            </x-modal>
        @endif
    @endforeach

    <x-modal id="kas-add-modal" title="Catat Transaksi" subtitle="Input transaksi kas/bank">
            <form action="{{ route('keuangan.kas.store') }}" method="POST" class="space-y-4">
            @csrf
            @include('partials.errors', ['bag' => 'kasAdd'])
            <div>
                <label for="kas_tanggal" class="mb-1 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="kas_tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="tipe" class="mb-1 block text-sm font-medium text-slate-700">Jenis <span class="text-red-500">*</span></label>
                    <select name="tipe" id="tipe" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="masuk" @selected(old('tipe') === 'masuk')>Masuk</option>
                        <option value="keluar" @selected(old('tipe') === 'keluar')>Keluar</option>
                    </select>
                </div>
                <div>
                    <label for="kas_rekening" class="mb-1 block text-sm font-medium text-slate-700">Rekening <span class="text-red-500">*</span></label>
                    <select name="rekening" id="kas_rekening" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="kas" @selected(old('rekening') === 'kas')>Kas</option>
                        <option value="bank" @selected(old('rekening') === 'bank')>Bank</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="jumlah" class="mb-1 block text-sm font-medium text-slate-700">Jumlah <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah') }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label for="keterangan" class="mb-1 block text-sm font-medium text-slate-700">Keterangan <span class="text-red-500">*</span></label>
                <textarea name="keterangan" id="keterangan" rows="2" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">{{ old('keterangan') }}</textarea>
            </div>
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-modal-close="kas-add-modal" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Transaksi</button>
            </div>
        </form>
    </x-modal>
@endsection

@push('scripts')
    @if ($errors->getBag('kasAdd')->isNotEmpty())
        <script>window.openModal('kas-add-modal');</script>
    @endif
    @foreach ($transactions as $transaction)
        @if ($errors->getBag('kasEdit'.$transaction->id)->isNotEmpty())
            <script>window.openModal('kas-edit-{{ $transaction->id }}');</script>
        @endif
    @endforeach
@endpush
