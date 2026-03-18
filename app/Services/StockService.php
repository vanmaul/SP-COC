<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\StockLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    public function __construct(
        protected NotificationService $notificationService,
        protected ActivityLogService $activityLogService
    ) {}

    public function addStock(
        Barang $barang,
        int $qty,
        string $keterangan,
        ?string $referensiType = null,
        ?int $referensiId = null
    ): StockLog {
        return DB::transaction(function () use ($barang, $qty, $keterangan, $referensiType, $referensiId) {
            $qtyBefore = $barang->stok;
            $barang->stok += $qty;
            $barang->save();

            $stockLog = StockLog::create([
                'barang_id' => $barang->id,
                'tipe' => 'masuk',
                'qty_before' => $qtyBefore,
                'qty_change' => $qty,
                'qty_after' => $barang->stok,
                'referensi_type' => $referensiType,
                'referensi_id' => $referensiId,
                'keterangan' => $keterangan,
                'user_id' => Auth::id(),
            ]);

            $this->activityLogService->log(
                'created',
                'stock',
                "Stok masuk: {$barang->nama_barang} +{$qty} {$barang->satuan->nama_satuan}",
                $stockLog
            );

            return $stockLog;
        });
    }

    public function reduceStock(
        Barang $barang,
        int $qty,
        string $keterangan,
        ?string $referensiType = null,
        ?int $referensiId = null
    ): StockLog {
        if ($barang->stok < $qty) {
            throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi. Tersedia: {$barang->stok}, Diminta: {$qty}");
        }

        return DB::transaction(function () use ($barang, $qty, $keterangan, $referensiType, $referensiId) {
            $qtyBefore = $barang->stok;
            $barang->stok -= $qty;
            $barang->save();

            $stockLog = StockLog::create([
                'barang_id' => $barang->id,
                'tipe' => 'keluar',
                'qty_before' => $qtyBefore,
                'qty_change' => -$qty,
                'qty_after' => $barang->stok,
                'referensi_type' => $referensiType,
                'referensi_id' => $referensiId,
                'keterangan' => $keterangan,
                'user_id' => Auth::id(),
            ]);

            $this->activityLogService->log(
                'created',
                'stock',
                "Stok keluar: {$barang->nama_barang} -{$qty} {$barang->satuan->nama_satuan}",
                $stockLog
            );

            // Check if stock is low
            if ($barang->isLowStock()) {
                $this->notificationService->notifyStokRendah($barang);
            }

            return $stockLog;
        });
    }

    public function adjustStock(
        Barang $barang,
        int $newQty,
        string $keterangan
    ): StockLog {
        return DB::transaction(function () use ($barang, $newQty, $keterangan) {
            $qtyBefore = $barang->stok;
            $qtyChange = $newQty - $qtyBefore;
            $barang->stok = $newQty;
            $barang->save();

            $stockLog = StockLog::create([
                'barang_id' => $barang->id,
                'tipe' => 'adjustment',
                'qty_before' => $qtyBefore,
                'qty_change' => $qtyChange,
                'qty_after' => $barang->stok,
                'keterangan' => $keterangan,
                'user_id' => Auth::id(),
            ]);

            $this->activityLogService->log(
                'created',
                'stock',
                "Stock adjustment: {$barang->nama_barang} dari {$qtyBefore} ke {$newQty}",
                $stockLog
            );

            return $stockLog;
        });
    }

    public function stockOpname(array $items, string $keterangan): void
    {
        DB::transaction(function () use ($items, $keterangan) {
            foreach ($items as $item) {
                $barang = Barang::findOrFail($item['barang_id']);
                $newQty = $item['qty'];
                
                $qtyBefore = $barang->stok;
                $qtyChange = $newQty - $qtyBefore;
                
                $barang->stok = $newQty;
                $barang->save();

                StockLog::create([
                    'barang_id' => $barang->id,
                    'tipe' => 'opname',
                    'qty_before' => $qtyBefore,
                    'qty_change' => $qtyChange,
                    'qty_after' => $barang->stok,
                    'keterangan' => $keterangan,
                    'user_id' => Auth::id(),
                ]);
            }

            $this->activityLogService->log(
                'created',
                'stock',
                "Stock opname dilakukan untuk " . count($items) . " barang"
            );
        });
    }

    public function getLowStockItems(int $limit = 50)
    {
        return Barang::whereRaw('stok <= minimal_stok')
            ->where('is_active', true)
            ->with(['kategori', 'satuan'])
            ->orderBy('stok', 'asc')
            ->limit($limit)
            ->get();
    }

    public function getStockHistory(Barang $barang, int $limit = 100)
    {
        return StockLog::where('barang_id', $barang->id)
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getStockMovement(string $startDate, string $endDate)
    {
        return StockLog::whereBetween('created_at', [$startDate, $endDate])
            ->with(['barang', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function checkStockAvailability(array $items): array
    {
        $unavailable = [];

        foreach ($items as $item) {
            $barang = Barang::find($item['barang_id']);
            
            if (!$barang) {
                $unavailable[] = [
                    'barang_id' => $item['barang_id'],
                    'reason' => 'Barang tidak ditemukan',
                ];
                continue;
            }

            if (!$barang->is_active) {
                $unavailable[] = [
                    'barang_id' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                    'reason' => 'Barang tidak aktif',
                ];
                continue;
            }

            if ($barang->stok < $item['qty']) {
                $unavailable[] = [
                    'barang_id' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                    'stok_tersedia' => $barang->stok,
                    'qty_diminta' => $item['qty'],
                    'reason' => 'Stok tidak mencukupi',
                ];
            }
        }

        return $unavailable;
    }
}
