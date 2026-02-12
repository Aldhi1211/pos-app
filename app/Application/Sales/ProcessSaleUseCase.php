<?php

namespace App\Application\Sales;

use App\Domain\Inventory\Services\FifoBatchAllocator;
use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use Illuminate\Support\Facades\DB;

final class ProcessSaleUseCase
{
    public function __construct(
        private FifoBatchAllocator $fifoAllocator
    ) {}

    public function execute(Uuid $productId, Uuid $outletId, Quantity $qty): void
    {
        DB::transaction(function () use ($productId, $outletId, $qty) {
            // 1. FIFO Allocation (lock + consume)
            $allocation = $this->fifoAllocator->allocate($productId, $outletId, $qty);

            // 2. Di sini nanti:
            //    - Buat stock_movements
            //    - Update stocks
            //    - Buat transactions
            //    - Buat transaction_items
            //    - Dispatch event ke queue
        });
    }
}
