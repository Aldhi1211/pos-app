<?php

namespace App\Domain\Inventory\Services;

use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Common\ValueObjects\Money;

final class FifoAllocationItem
{
    public function __construct(
        private Uuid $batchId,
        private Quantity $quantityTaken,
        private Money $costPerUnit
    ) {}

    public function batchId(): Uuid
    {
        return $this->batchId;
    }

    public function quantityTaken(): Quantity
    {
        return $this->quantityTaken;
    }

    public function costPerUnit(): Money
    {
        return $this->costPerUnit;
    }
}
