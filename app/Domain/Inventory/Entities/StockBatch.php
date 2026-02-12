<?php

namespace App\Domain\Inventory\Entities;

use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use App\Domain\Common\ValueObjects\Money;

final class StockBatch
{
    private Uuid $id;
    private Uuid $productId;
    private Uuid $outletId;
    private Quantity $qtyRemaining;
    private Money $costPerUnit;
    private \DateTimeImmutable $receivedAt;

    public function __construct(
        Uuid $id,
        Uuid $productId,
        Uuid $outletId,
        Quantity $qtyRemaining,
        Money $costPerUnit,
        \DateTimeImmutable $receivedAt
    ) {
        $this->id = $id;
        $this->productId = $productId;
        $this->outletId = $outletId;
        $this->qtyRemaining = $qtyRemaining;
        $this->costPerUnit = $costPerUnit;
        $this->receivedAt = $receivedAt;
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function productId(): Uuid
    {
        return $this->productId;
    }

    public function outletId(): Uuid
    {
        return $this->outletId;
    }

    public function qtyRemaining(): Quantity
    {
        return $this->qtyRemaining;
    }

    public function costPerUnit(): Money
    {
        return $this->costPerUnit;
    }

    public function receivedAt(): \DateTimeImmutable
    {
        return $this->receivedAt;
    }

    /**
     * Kurangi stok batch ini (FIFO consume).
     * Tidak boleh minus. Kalau kurang, exception.
     */
    public function consume(Quantity $qty): void
    {
        $this->qtyRemaining = $this->qtyRemaining->subtract($qty);
    }
}
