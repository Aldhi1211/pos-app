<?php

namespace App\Domain\Inventory\Repositories;

use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Inventory\Entities\StockBatch;

interface StockBatchRepository
{
    /**
     * Ambil semua batch FIFO untuk produk+outlet, di-lock (FOR UPDATE).
     * Urut dari yang paling tua (received_at ASC).
     *
     * @return StockBatch[]
     */
    public function lockFifoBatches(Uuid $productId, Uuid $outletId): array;

    /**
     * Simpan perubahan batch (qty_remaining).
     */
    public function save(StockBatch $batch): void;
}
