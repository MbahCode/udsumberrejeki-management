@extends('layouts.app')

@section('title', 'Piutang')
@section('subtitle', 'Daftar piutang customer')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('keuangan.piutang.index') }}" class="flex flex-wrap items-end gap-2">
            <div>
                <label for="customer_id" class="block text-xs font-medium text-gray-500 mb-1">Customer</label>
                <select name="customer_id" id="customer_id"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
                    <option value="">Semua</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(request('customer_id') == $customer->id)>{{ $customer->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" id="status"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:ring focus:ring-teal-200 focus:outline-none">
                    <option value="">Belum Lunas / Sebagian</option>
                    <option value="belum_lunas" @selected(request('status') === 'belum_lunas')>Belum Lunas</option>
                    <option value="sebagian" @selected(request('status') === 'sebagian')>Sebagian</option>
                    <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50">Filter</button>
            <a href="{{ route('keuangan.piutang.index') }}" class="px-4 py-2 text-gray-500 text-sm hover:text-gray-700">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Terbayar</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($receivables as $receivable)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $receivable->sale?->kode_invoice ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $receivable->customer?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $receivable->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $receivable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-gray-800">Rp {{ number_format($receivable->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-gray-800">Rp {{ number_format($receivable->terbayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium text-red-600">Rp {{ number_format($receivable->sisa, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($receivable->status === 'lunas')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Lunas</span>
                                @elseif ($receivable->status === 'sebagian')
                                    <span class="px-2 py-1 text-xs font-medium text-amber-700 bg-amber-100 rounded">Sebagian</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                @if ($receivable->status !== 'lunas')
                                    <button type="button" class="bayar-toggle text-teal-600 hover:text-teal-800" data-target="bayar-{{ $receivable->id }}">Bayar</button>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @if ($receivable->status !== 'lunas')
                            <tr id="bayar-{{ $receivable->id }}" class="hidden bg-gray-50">
                                <td colspan="9" class="px-4 py-4">
                                    <form action="{{ route('keuangan.piutang.bayar', $receivable) }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                                        @csrf
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 mb-1">Tanggal Bayar</label>
                                            <input type="date" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}" required
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 mb-1">Jumlah Bayar</label>
                                            <input type="number" step="0.01" min="1" max="{{ $receivable->sisa }}" name="jumlah_bayar" value="{{ $receivable->sisa }}" required
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 mb-1">Metode</label>
                                            <select name="metode" required
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                                <option value="tunai">Tunai</option>
                                                <option value="transfer">Transfer</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 mb-1">No Bukti</label>
                                            <input type="text" name="no_bukti"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-500 mb-1">Diterima Oleh</label>
                                            <input type="text" name="diterima_oleh"
                                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">Simpan</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">Tidak ada piutang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $receivables->withQueryString()->links() }}
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.bayar-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = document.getElementById(this.dataset.target);
            if (row) {
                row.classList.toggle('hidden');
            }
        });
    });
</script>
@endpush
