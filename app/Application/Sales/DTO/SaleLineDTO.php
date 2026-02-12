<?php

namespace App\Application\Sales\DTO;

final class SaleLineDTO
{
    public function __construct(
        public readonly string $productId,
        public readonly string $qty,          // decimal string
        public readonly string $sellingPrice // decimal string per unit
    ) {}
}
