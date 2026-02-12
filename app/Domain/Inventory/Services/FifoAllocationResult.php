<?php

namespace App\Domain\Inventory\Services;

use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Common\ValueObjects\Money;

final class FifoAllocationResult
{
    /** @var FifoAllocationItem[] */
    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    /** @return FifoAllocationItem[] */
    public function items(): array
    {
        return $this->items;
    }

    public function totalQuantity(): Quantity
    {
        $total = new Quantity('0');
        foreach ($this->items as $item) {
            $total = $total->add($item->quantityTaken());
        }
        return $total;
    }

    public function totalCost(): Money
    {
        $total = new Money(0);
        foreach ($this->items as $item) {
            $lineCost = $item->costPerUnit()->multiply((int)$item->quantityTaken()->toString());
            $total = $total->add($lineCost);
        }
        return $total;
    }
}
