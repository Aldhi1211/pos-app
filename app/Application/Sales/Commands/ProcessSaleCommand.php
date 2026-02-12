<?php

namespace App\Application\Sales\Commands;

use App\Application\Sales\DTO\SaleLineDTO;

final class ProcessSaleCommand
{
    /**
     * @param SaleLineDTO[] $lines
     */
    public function __construct(
        public readonly string $outletId,
        public readonly ?string $cashierId,
        public readonly string $paymentMethod,
        public readonly array $lines,
        public readonly \DateTimeImmutable $occurredAt,
    ) {}
}
