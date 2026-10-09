<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use App\Models\Petani;
use App\Models\Supplier;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class HutangController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    public function index(Request $request)
    {
        $query = Payable::query();

        if ($request->filled('pihak_type')) {
            $query->where('pihak_type', $request->pihak_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['belum_lunas', 'sebagian']);
        }

        $payables = $query->orderBy('jatuh_tempo')->paginate(20);

        // Load pihak dynamically
        $payables->getCollection()->transform(function ($payable) {
            if ($payable->pihak_type === 'petani') {
                $payable->pihak = Petani::find($payable->pihak_id);
            } else {
                $payable->pihak = Supplier::find($payable->pihak_id);
            }

            return $payable;
        });

        return view('keuangan.hutang.index', compact('payables'));
    }

    public function bayar(Request $request, Payable $payable)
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
            $this->financeService->payPayable($payable->id, $validated);

            return back()->with('success', 'Pembayaran hutang berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
