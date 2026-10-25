<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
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

    public function bayar(StorePaymentRequest $request, Receivable $receivable)
    {
        try {
            $this->financeService->payReceivable($receivable->id, $request->validated());

            return back()->with('success', 'Pembayaran piutang berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
