<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAttachmentRequest;
use App\Models\Attachment;
use App\Models\KrosokPurchase;
use App\Models\Payment;
use App\Models\Sale;
use App\Services\AttachmentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function __construct(
        protected AttachmentService $attachmentService
    ) {}

    public function storeSale(StoreAttachmentRequest $request, Sale $sale): RedirectResponse
    {
        return $this->storeFor($request, $sale);
    }

    public function storePurchase(StoreAttachmentRequest $request, KrosokPurchase $pembelian): RedirectResponse
    {
        return $this->storeFor($request, $pembelian);
    }

    public function storePayment(StoreAttachmentRequest $request, Payment $payment): RedirectResponse
    {
        return $this->storeFor($request, $payment);
    }

    public function destroy(Request $request, string $type, int $id, string $jenis): RedirectResponse
    {
        $owner = $this->resolveOwner($type, $id);

        if (! array_key_exists($jenis, Attachment::JENIS)) {
            return back()->with('error', 'Jenis bukti tidak dikenal.');
        }

        $this->attachmentService->delete($owner, $jenis);

        return back()->with('success', 'Bukti '.Attachment::JENIS[$jenis].' berhasil dihapus.');
    }

    private function storeFor(StoreAttachmentRequest $request, Model $owner): RedirectResponse
    {
        $files = [];

        foreach (array_keys(Attachment::JENIS) as $jenis) {
            $files[$jenis] = $request->file($jenis);
        }

        try {
            $this->attachmentService->syncBuktiSet($owner, $files, (int) $request->user()->id);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Bukti transaksi berhasil disimpan.');
    }

    private function resolveOwner(string $type, int $id): Model
    {
        return match ($type) {
            'sale' => Sale::findOrFail($id),
            'purchase' => KrosokPurchase::findOrFail($id),
            'payment' => Payment::findOrFail($id),
            default => abort(404),
        };
    }
}
