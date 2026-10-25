<?php

namespace App\Services;

use App\Models\Attachment;
use App\Models\CashTransaction;
use App\Models\KrosokHarvest;
use App\Models\KrosokPurchase;
use App\Models\Payable;
use App\Models\Payment;
use App\Models\Receivable;
use App\Models\Sale;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FinanceService
{
    public function __construct(
        protected AttachmentService $attachmentService
    ) {}

    public function createReceivable(Sale $sale): Receivable
    {
        return Receivable::create([
            'sale_id' => $sale->id,
            'customer_id' => $sale->customer_id,
            'tanggal' => $sale->tanggal,
            'total' => $sale->sisa_bayar,
            'terbayar' => 0,
            'sisa' => $sale->sisa_bayar,
            'status' => 'belum_lunas',
            'jatuh_tempo' => $sale->jatuh_tempo,
        ]);
    }

    public function createPayable(string $refType, int $refId, string $pihakType, int $pihakId, array $data): Payable
    {
        return Payable::create([
            'ref_type' => $refType,
            'ref_id' => $refId,
            'pihak_type' => $pihakType,
            'pihak_id' => $pihakId,
            'tanggal' => $data['tanggal'],
            'total' => $data['total'],
            'terbayar' => $data['terbayar'] ?? 0,
            'sisa' => $data['sisa'] ?? $data['total'],
            'status' => $data['status'] ?? 'belum_lunas',
            'jatuh_tempo' => $data['jatuh_tempo'] ?? null,
        ]);
    }

    public function payReceivable(int $receivableId, array $data): Payment
    {
        return DB::transaction(function () use ($receivableId, $data) {
            $receivable = Receivable::findOrFail($receivableId);

            // Validasi jumlah bayar
            if ($data['jumlah_bayar'] > $receivable->sisa) {
                throw new \Exception('Jumlah bayar melebihi sisa piutang. Sisa: Rp '.number_format($receivable->sisa, 0, ',', '.'));
            }

            // Buat payment record
            $payment = Payment::create([
                'ref_type' => 'receivable',
                'ref_id' => $receivable->id,
                'pihak_type' => 'customer',
                'pihak_id' => $receivable->customer_id,
                'tanggal_bayar' => $data['tanggal_bayar'],
                'jumlah_bayar' => $data['jumlah_bayar'],
                'metode' => $data['metode'], // tunai atau transfer
                'no_bukti' => $data['no_bukti'] ?? null,
                'diterima_oleh' => $data['diterima_oleh'] ?? auth()->user()?->name,
                'keterangan' => $data['keterangan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            $this->attachPaymentFiles($payment, $data);

            // Update receivable
            $receivable->terbayar += $data['jumlah_bayar'];
            $receivable->sisa = $receivable->total - $receivable->terbayar;

            if ($receivable->sisa <= 0) {
                $receivable->status = 'lunas';
            } elseif ($receivable->terbayar > 0) {
                $receivable->status = 'sebagian';
            }

            $receivable->save();

            // Update sale status
            $sale = $receivable->sale;
            $sale->status_bayar = $receivable->status;
            $sale->sisa_bayar = $receivable->sisa;
            $sale->save();

            // Buat cash transaction
            $rekening = $data['metode'] === 'tunai' ? 'kas' : 'bank';
            $this->createCashTransaction(
                'masuk',
                'pelunasan_piutang',
                'payment',
                $payment->id,
                $data['jumlah_bayar'],
                $rekening,
                $data['tanggal_bayar'],
                "Pelunasan piutang invoice {$sale->kode_invoice}"
            );

            return $payment->load('user');
        });
    }

    public function payPayable(int $payableId, array $data): Payment
    {
        return DB::transaction(function () use ($payableId, $data) {
            $payable = Payable::findOrFail($payableId);

            // Validasi jumlah bayar
            if ($data['jumlah_bayar'] > $payable->sisa) {
                throw new \Exception('Jumlah bayar melebihi sisa hutang. Sisa: Rp '.number_format($payable->sisa, 0, ',', '.'));
            }

            // Buat payment record
            $payment = Payment::create([
                'ref_type' => 'payable',
                'ref_id' => $payable->id,
                'pihak_type' => $payable->pihak_type,
                'pihak_id' => $payable->pihak_id,
                'tanggal_bayar' => $data['tanggal_bayar'],
                'jumlah_bayar' => $data['jumlah_bayar'],
                'metode' => $data['metode'],
                'no_bukti' => $data['no_bukti'] ?? null,
                'diterima_oleh' => $data['diterima_oleh'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            $this->attachPaymentFiles($payment, $data);

            // Update payable
            $payable->terbayar += $data['jumlah_bayar'];
            $payable->sisa = $payable->total - $payable->terbayar;

            if ($payable->sisa <= 0) {
                $payable->status = 'lunas';
            } elseif ($payable->terbayar > 0) {
                $payable->status = 'sebagian';
            }

            $payable->save();

            // Update harvest/purchase status
            if ($payable->ref_type === 'krosok_harvest') {
                $harvest = KrosokHarvest::find($payable->ref_id);
                if ($harvest) {
                    $harvest->terbayar = $payable->terbayar;
                    $harvest->sisa_bayar = $payable->sisa;
                    $harvest->status_bayar = $payable->status;
                    $harvest->save();
                }
            } elseif ($payable->ref_type === 'krosok_purchase') {
                $purchase = KrosokPurchase::find($payable->ref_id);
                if ($purchase) {
                    $purchase->terbayar = $payable->terbayar;
                    $purchase->sisa_bayar = $payable->sisa;
                    $purchase->status_bayar = $payable->status;
                    $purchase->save();
                }
            }

            // Buat cash transaction
            $rekening = $data['metode'] === 'tunai' ? 'kas' : 'bank';
            $pihakLabel = $payable->pihak_type === 'petani' ? 'petani' : 'supplier';

            $this->createCashTransaction(
                'keluar',
                'pelunasan_hutang',
                'payment',
                $payment->id,
                $data['jumlah_bayar'],
                $rekening,
                $data['tanggal_bayar'],
                "Pelunasan hutang ke {$pihakLabel}"
            );

            return $payment->load('user');
        });
    }

    public function createCashTransaction(
        string $tipe,
        string $kategori,
        ?string $sumberRef,
        ?int $sumberId,
        float $jumlah,
        string $rekening,
        string $tanggal,
        ?string $keterangan = null
    ): CashTransaction {
        return CashTransaction::create([
            'tanggal' => $tanggal,
            'tipe' => $tipe,
            'kategori' => $kategori,
            'sumber_ref' => $sumberRef,
            'sumber_id' => $sumberId,
            'jumlah' => $jumlah,
            'rekening' => $rekening,
            'keterangan' => $keterangan,
            'user_id' => auth()->id(),
        ]);
    }

    public function deletePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            foreach (['bukti_nota_path', 'bukti_bayar_path', 'screenshot_transfer_path'] as $field) {
                if ($payment->{$field}) {
                    Storage::disk('public')->delete($payment->{$field});
                }
            }

            $this->attachmentService->deleteAll($payment);

            if ($payment->ref_type === 'receivable') {
                $receivable = Receivable::findOrFail($payment->ref_id);

                $receivable->terbayar = max($receivable->terbayar - $payment->jumlah_bayar, 0);
                $receivable->sisa = $receivable->total - $receivable->terbayar;
                $receivable->status = match (true) {
                    $receivable->terbayar <= 0 => 'belum_lunas',
                    $receivable->sisa <= 0 => 'lunas',
                    default => 'sebagian',
                };
                $receivable->save();

                $sale = $receivable->sale;
                if ($sale) {
                    $sale->status_bayar = $receivable->status;
                    $sale->sisa_bayar = $receivable->sisa;
                    $sale->save();
                }
            } else {
                $payable = Payable::findOrFail($payment->ref_id);

                $payable->terbayar = max($payable->terbayar - $payment->jumlah_bayar, 0);
                $payable->sisa = $payable->total - $payable->terbayar;
                $payable->status = match (true) {
                    $payable->terbayar <= 0 => 'belum_lunas',
                    $payable->sisa <= 0 => 'lunas',
                    default => 'sebagian',
                };
                $payable->save();

                if ($payable->ref_type === 'krosok_harvest') {
                    $harvest = KrosokHarvest::find($payable->ref_id);
                    if ($harvest) {
                        $harvest->terbayar = $payable->terbayar;
                        $harvest->sisa_bayar = $payable->sisa;
                        $harvest->status_bayar = $payable->status;
                        $harvest->save();
                    }
                } elseif ($payable->ref_type === 'krosok_purchase') {
                    $purchase = KrosokPurchase::find($payable->ref_id);
                    if ($purchase) {
                        $purchase->terbayar = $payable->terbayar;
                        $purchase->sisa_bayar = $payable->sisa;
                        $purchase->status_bayar = $payable->status;
                        $purchase->save();
                    }
                }
            }

            CashTransaction::where('sumber_ref', 'payment')
                ->where('sumber_id', $payment->id)
                ->delete();

            $payment->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function attachPaymentFiles(Payment $payment, array $data): void
    {
        $files = [];

        foreach (array_keys(Attachment::JENIS) as $jenis) {
            $files[$jenis] = ($data[$jenis] ?? null) instanceof UploadedFile ? $data[$jenis] : null;
        }

        if (array_filter($files) === []) {
            return;
        }

        $this->attachmentService->syncPaymentBukti($payment, $files);
    }

    public function getCashBalance(?string $rekening = null): float
    {
        $query = CashTransaction::query();

        if ($rekening) {
            $query->where('rekening', $rekening);
        }

        $masuk = $query->clone()->where('tipe', 'masuk')->sum('jumlah');
        $keluar = $query->clone()->where('tipe', 'keluar')->sum('jumlah');

        return $masuk - $keluar;
    }

    public function getReceivableAging(int $customerId)
    {
        $receivables = Receivable::where('customer_id', $customerId)
            ->where('status', '!=', 'lunas')
            ->with('sale')
            ->get();

        $aging = [
            '0-30' => 0,
            '31-60' => 0,
            '61-90' => 0,
            '>90' => 0,
        ];

        foreach ($receivables as $receivable) {
            $days = now()->diffInDays($receivable->tanggal);

            if ($days <= 30) {
                $aging['0-30'] += $receivable->sisa;
            } elseif ($days <= 60) {
                $aging['31-60'] += $receivable->sisa;
            } elseif ($days <= 90) {
                $aging['61-90'] += $receivable->sisa;
            } else {
                $aging['>90'] += $receivable->sisa;
            }
        }

        return $aging;
    }
}
