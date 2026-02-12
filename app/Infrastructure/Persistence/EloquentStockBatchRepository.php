<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Inventory\Repositories\StockBatchRepository;
use App\Domain\Inventory\Entities\StockBatch;
use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Common\ValueObjects\Money;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

final class EloquentStockBatchRepository implements StockBatchRepository
{
    public function lockFifoBatches(Uuid $productId, Uuid $outletId): array
    {
        $rows = DB::table('stock_batches')
            ->where('product_id', $productId->toString())
            ->where('outlet_id', $outletId->toString())
            ->where('qty_remaining', '>', 0)
            ->orderBy('received_at', 'asc')
            ->lockForUpdate()   // <-- INI KUNCI RACE CONDITION
            ->get();

        $batches = [];

        foreach ($rows as $row) {
            $batches[] = new StockBatch(
                Uuid::fromString($row->id),
                Uuid::fromString($row->product_id),
                Uuid::fromString($row->outlet_id),
                new Quantity((string)$row->qty_remaining),
                Money::fromDecimal((string)$row->cost_per_unit),
                new \DateTimeImmutable($row->received_at)
            );
        }

        return $batches;
    }

    public function save(StockBatch $batch): void
    {
        DB::table('stock_batches')
            ->where('id', $batch->id()->toString())
            ->update([
                'qty_remaining' => $batch->qtyRemaining()->toString(),
                'updated_at' => now()
            ]);
    }
}
