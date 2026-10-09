<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class KasController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    public function index(Request $request)
    {
        $query = CashTransaction::with('user');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('rekening')) {
            $query->where('rekening', $request->rekening);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%")
                    ->orWhere('rekening', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal', $search);
                }
            });
        }

        $allTransactions = $query->orderBy('tanggal')->orderBy('id')->get();

        // Hitung running balance atas seluruh data terfilter
        $balance = 0;
        $allTransactions->transform(function ($transaction) use (&$balance) {
            if ($transaction->tipe === 'masuk') {
                $balance += $transaction->jumlah;
            } else {
                $balance -= $transaction->jumlah;
            }
            $transaction->saldo_running = $balance;

            return $transaction;
        });

        $perPage = 10;
        $page = Paginator::resolveCurrentPage() ?: 1;

        $transactions = new LengthAwarePaginator(
            $allTransactions->forPage($page, $perPage)->values(),
            $allTransactions->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        $saldoKas = $this->financeService->getCashBalance('kas');
        $saldoBank = $this->financeService->getCashBalance('bank');

        $totalMasuk = (float) $allTransactions->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = (float) $allTransactions->where('tipe', 'keluar')->sum('jumlah');

        return view('keuangan.kas.index', compact('transactions', 'saldoKas', 'saldoBank', 'totalMasuk', 'totalKeluar'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:1',
            'rekening' => 'required|in:kas,bank',
            'keterangan' => 'required|string',
        ]);

        $this->financeService->createCashTransaction(
            $validated['tipe'],
            'lain_lain',
            null,
            null,
            $validated['jumlah'],
            $validated['rekening'],
            $validated['tanggal'],
            $validated['keterangan']
        );

        return back()->with('success', 'Transaksi kas berhasil dicatat');
    }

    public function edit(CashTransaction $keuangan)
    {
        if ($keuangan->sumber_ref !== null) {
            return redirect()->route('keuangan.kas.index')
                ->with('error', 'Transaksi otomatis (dari penjualan/panen/pembelian) tidak bisa diubah dari sini.');
        }

        return view('keuangan.kas.edit', compact('keuangan'));
    }

    public function update(Request $request, CashTransaction $keuangan)
    {
        if ($keuangan->sumber_ref !== null) {
            return redirect()->route('keuangan.kas.index')
                ->with('error', 'Transaksi otomatis (dari penjualan/panen/pembelian) tidak bisa diubah dari sini.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|min:1',
            'rekening' => 'required|in:kas,bank',
            'keterangan' => 'required|string',
        ]);

        $keuangan->update($validated);

        return redirect()->route('keuangan.kas.index')
            ->with('success', 'Transaksi kas berhasil diupdate');
    }

    public function destroy(CashTransaction $keuangan)
    {
        if ($keuangan->sumber_ref !== null) {
            return redirect()->route('keuangan.kas.index')
                ->with('error', 'Transaksi otomatis (dari penjualan/panen/pembelian) tidak bisa dihapus dari sini.');
        }

        $keuangan->delete();

        return redirect()->route('keuangan.kas.index')
            ->with('success', 'Transaksi kas berhasil dihapus');
    }
}
