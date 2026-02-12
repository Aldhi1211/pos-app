<?php

namespace App\Application\Sales\UseCases;

use App\Application\Sales\Commands\ProcessSaleCommand;
use App\Domain\Inventory\Services\FifoBatchAllocator;
use App\Domain\Common\ValueObjects\Uuid;
use App\Domain\Common\ValueObjects\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class ProcessSaleUseCase
{
    public function __construct(
        private FifoBatchAllocator $fifoAllocator
    ) {}

    public function execute(ProcessSaleCommand $command): string
    {
        return DB::transaction(function () use ($command) {

            $transactionId = (string) Str::uuid();

            $totalGross  = '0';
            $totalCost   = '0';
            $totalProfit = '0';

            // 1. Buat header transaksi dulu (placeholder total)
            DB::table('transactions')->insert([
                'id' => $transactionId,
                'outlet_id' => $command->outletId,
                'cashier_id' => $command->cashierId,
                'type' => 'sale',
                'reference_transaction_id' => null,
                'total_gross_snapshot' => '0',
                'total_cost_snapshot' => '0',
                'total_profit_snapshot' => '0',
                'payment_method' => $command->paymentMethod,
                'occurred_at' => $command->occurredAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($command->lines as $line) {

                $productId = Uuid::fromString($line->productId);
                $outletId  = Uuid::fromString($command->outletId);
                $qty       = new Quantity($line->qty);

                // 2. FIFO Allocation (sudah lock batch di domain layer)
                $allocation = $this->fifoAllocator->allocate(
                    $productId,
                    $outletId,
                    $qty
                );

                foreach ($allocation->items() as $alloc) {

                    $batchId   = $alloc->batchId()->toString();
                    $batchQty  = $alloc->quantityTaken()->toString(); // string
                    $costUnit  = $alloc->costPerUnit()->toDecimal();  // string "10000.00"
                    $sellUnit  = $line->sellingPrice;                 // string

                    $lineGross  = bcmul($batchQty, $sellUnit, 2);
                    $lineCost   = bcmul($batchQty, $costUnit, 2);
                    $lineProfit = bcsub($lineGross, $lineCost, 2);

                    $totalGross  = bcadd($totalGross,  $lineGross, 2);
                    $totalCost   = bcadd($totalCost,   $lineCost, 2);
                    $totalProfit = bcadd($totalProfit, $lineProfit, 2);

                    // 3. transaction_items (ledger)
                    DB::table('transaction_items')->insert([
                        'id' => (string) Str::uuid(),
                        'transaction_id' => $transactionId,
                        'product_id' => $line->productId,
                        'stock_batch_id' => $batchId,
                        'qty' => $batchQty,

                        'selling_price_snapshot' => $sellUnit,
                        'cost_price_snapshot'    => $costUnit,

                        'total_gross_snapshot'   => $lineGross,   // WAJIB
                        'total_cost_snapshot'    => $lineCost,    // WAJIB
                        'total_profit_snapshot'  => $lineProfit,  // WAJIB

                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('stock_movements')->insert([
                        'id' => (string) Str::uuid(),
                        'product_id' => $line->productId,
                        'outlet_id' => $command->outletId,
                        'stock_batch_id' => $batchId,

                        // arah pergerakan stok
                        'direction' => 'OUT',

                        // selalu positif, arah diwakili oleh direction
                        'qty' => $batchQty,

                        // snapshot HPP per unit
                        'cost_per_unit_snapshot' => $costUnit,

                        // referensi transaksi
                        'transaction_id' => $transactionId,

                        'performed_by' => $command->cashierId,
                        'occurred_at' => $command->occurredAt,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    // 5. Kurangi batch FIFO
                    DB::table('stock_batches')
                        ->where('id', $batchId)
                        ->decrement('qty_remaining', $batchQty);

                    // 6. Kurangi stok agregat
                    DB::table('stocks')
                        ->where('product_id', $line->productId)
                        ->where('outlet_id', $command->outletId)
                        ->decrement('quantity_current', $batchQty);
                }
            }

            // 7. Update snapshot total
            DB::table('transactions')
                ->where('id', $transactionId)
                ->update([
                    'total_gross_snapshot' => $totalGross,
                    'total_cost_snapshot' => $totalCost,
                    'total_profit_snapshot' => $totalProfit,
                    'updated_at' => now(),
                ]);

            return $transactionId;
        });
    }
}
