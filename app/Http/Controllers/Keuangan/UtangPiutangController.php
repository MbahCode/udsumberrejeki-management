<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use App\Models\Payment;
use App\Models\Petani;
use App\Models\Receivable;
use App\Models\Supplier;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class UtangPiutangController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $receivableQuery = Receivable::with(['customer', 'sale', 'payments'])
            ->whereIn('status', ['belum_lunas', 'sebagian']);

        $payableQuery = Payable::with('payments')
            ->whereIn('status', ['belum_lunas', 'sebagian']);

        if ($search !== '') {
            $receivableQuery->where(function ($q) use ($search) {
                $q->whereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('sale', fn ($s) => $s->where('kode_invoice', 'like', "%{$search}%"));
            });

            $petaniIds = Petani::where('nama', 'like', "%{$search}%")->pluck('id');
            $supplierIds = Supplier::where('nama', 'like', "%{$search}%")->pluck('id');

            $payableQuery->where(function ($q) use ($search, $petaniIds, $supplierIds) {
                $q->where(fn ($qq) => $qq->where('pihak_type', 'petani')->whereIn('pihak_id', $petaniIds))
                    ->orWhere(fn ($qq) => $qq->where('pihak_type', 'supplier')->whereIn('pihak_id', $supplierIds));

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal', $search);
                }
            });
        }

        $totalPiutang = (clone $receivableQuery)->sum('sisa');
        $totalHutang = (clone $payableQuery)->sum('sisa');

        $receivables = $receivableQuery
            ->orderBy('jatuh_tempo')
            ->orderBy('id')
            ->paginate(10, ['*'], 'page_piutang')
            ->withQueryString();

        $payables = $payableQuery
            ->orderBy('jatuh_tempo')
            ->orderBy('id')
            ->paginate(10, ['*'], 'page_hutang')
            ->withQueryString();

        return view('utang-piutang.index', compact(
            'receivables',
            'payables',
            'totalPiutang',
            'totalHutang'
        ));
    }

    public function bayarPiutang(Request $request, Receivable $receivable)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode' => 'required|in:tunai,transfer',
            'no_bukti' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $this->financeService->payReceivable($receivable->id, $validated);

            return back()->with('success', 'Pembayaran piutang berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function bayarHutang(Request $request, Payable $payable)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode' => 'required|in:tunai,transfer',
            'no_bukti' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $this->financeService->payPayable($payable->id, $validated);

            return back()->with('success', 'Pembayaran hutang berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroyPayment(Payment $payment)
    {
        try {
            $this->financeService->deletePayment($payment);

            return back()->with('success', 'Pembayaran berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
