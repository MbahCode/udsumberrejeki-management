<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Receivable;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    public function index(Request $request)
    {
        $query = Receivable::with(['customer', 'sale']);

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['belum_lunas', 'sebagian']);
        }

        $receivables = $query->orderBy('jatuh_tempo')->paginate(20);
        $customers = Customer::has('receivables')->orderBy('nama')->get();

        return view('keuangan.piutang.index', compact('receivables', 'customers'));
    }

    public function bayar(Request $request, Receivable $receivable)
    {
        $validated = $request->validate([
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode' => 'required|in:tunai,transfer',
            'no_bukti' => 'nullable|string|max:100',
            'diterima_oleh' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $this->financeService->payReceivable($receivable->id, $validated);

            return back()->with('success', 'Pembayaran piutang berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
