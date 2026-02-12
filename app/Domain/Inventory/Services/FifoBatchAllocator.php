<?php

namespace App\Domain\Inventory\Services;

use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Inventory\Repositories\StockBatchRepository;
use App\Domain\Inventory\Entities\StockBatch;

final class FifoBatchAllocator
{
    public function __construct(
        private StockBatchRepository $batchRepository
    ) {}

    public function allocate(
        Uuid $productId,
        Uuid $outletId,
        Quantity $requiredQty
    ): FifoAllocationResult {
        $batches = $this->batchRepository->lockFifoBatches($productId, $outletId);

        $remaining = $requiredQty;
        $allocations = [];

        foreach ($batches as $batch) {
            if ($remaining->isZero()) {
                break;
            }

            $available = $batch->qtyRemaining();

            if (bccomp($available->toString(), $remaining->toString(), 3) >= 0) {
                // batch cukup
                $batch->consume($remaining);

                $allocations[] = new FifoAllocationItem(
                    $batch->id(),
                    $remaining,
                    $batch->costPerUnit()
                );

                $this->batchRepository->save($batch);
                $remaining = new Quantity('0');
            } else {
                // batch tidak cukup, habiskan batch ini
                $batch->consume($available);

                $allocations[] = new FifoAllocationItem(
                    $batch->id(),
                    $available,
                    $batch->costPerUnit()
                );

                $this->batchRepository->save($batch);
                $remaining = $remaining->subtract($available);
            }
        }

        if (!$remaining->isZero()) {
            throw new \RuntimeException("Insufficient stock for product {$productId->toString()}");
        }

        return new FifoAllocationResult($allocations);
    }
}
