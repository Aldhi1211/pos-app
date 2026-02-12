<?php

namespace App\Application\Sales\UseCases;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

final class CorrectTransactionUseCase
{
    /**
     * @param string $referenceTransactionId
     * @param array $lines [
     *   [
     *     'product_id' => string,
     *     'stock_batch_id' => string|null,
     *     'qty' => string,              // biasanya "1" (unit koreksi), bukan 0
     *     'delta_selling' => string,    // contoh: "-1000.00"
     *     'delta_cost' => string        // contoh: "-1000.00"
     *   ]
     * ]
     * @param string $performedBy
     * @param Carbon $occurredAt
     */
    public function execute(
        string $referenceTransactionId,
        array $lines,
        string $performedBy,
        Carbon $occurredAt
    ): string {
        return DB::transaction(function () use (
            $referenceTransactionId,
            $lines,
            $performedBy,
            $occurredAt
        ) {

            // 1. Lock transaksi referensi
            $original = DB::table('transactions')
                ->where('id', $referenceTransactionId)
                ->lockForUpdate()
                ->first();

            if (!$original) {
                throw new \DomainException('Reference transaction not found.');
            }

            if ($original->type === 'correction') {
                throw new \DomainException('Correction cannot be corrected. Create new correction instead.');
            }

            if (!in_array($original->type, ['sale', 'void'])) {
                throw new \DomainException('Only sale or void transactions can be corrected.');
            }

            $correctionId = (string) Str::uuid();

            $totalGrossDelta  = '0';
            $totalCostDelta   = '0';
            $totalProfitDelta = '0';

            // 2. Insert header correction (snapshot delta)
            DB::table('transactions')->insert([
                'id' => $correctionId,
                'outlet_id' => $original->outlet_id,
                'cashier_id' => $performedBy,
                'type' => 'correction',
                'reference_transaction_id' => $referenceTransactionId,
                'total_gross_snapshot' => '0',
                'total_cost_snapshot' => '0',
                'total_profit_snapshot' => '0',
                'payment_method' => $original->payment_method,
                'occurred_at' => $occurredAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3. Insert ledger lines (delta only, no stock mutation)
            foreach ($lines as $line) {

                $qty = $line['qty'] ?? '1';

                $deltaGross  = $line['delta_selling']; // bisa negatif / positif
                $deltaCost   = $line['delta_cost'];
                $deltaProfit = bcsub($deltaGross, $deltaCost, 2);

                DB::table('transaction_items')->insert([
                    'id' => (string) Str::uuid(),
                    'transaction_id' => $correctionId,
                    'product_id' => $line['product_id'],
                    'stock_batch_id' => $line['stock_batch_id'] ?? null,
                    'qty' => $qty, // tetap positif, arah dibaca dari type=correction
                    'selling_price_snapshot' => $deltaGross,
                    'cost_price_snapshot' => $deltaCost,
                    'total_profit_snapshot' => $deltaProfit,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $totalGrossDelta  = bcadd($totalGrossDelta,  $deltaGross, 2);
                $totalCostDelta   = bcadd($totalCostDelta,   $deltaCost, 2);
                $totalProfitDelta = bcadd($totalProfitDelta, $deltaProfit, 2);
            }

            // 4. Update snapshot header
            DB::table('transactions')
                ->where('id', $correctionId)
                ->update([
                    'total_gross_snapshot'  => $totalGrossDelta,
                    'total_cost_snapshot'   => $totalCostDelta,
                    'total_profit_snapshot' => $totalProfitDelta,
                    'updated_at' => now(),
                ]);

            return $correctionId;
        });
    }
}
