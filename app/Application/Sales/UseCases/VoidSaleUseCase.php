<?php

namespace App\Application\Sales\UseCases;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

final class VoidSaleUseCase
{
    public function execute(string $referenceTransactionId, string $performedBy, Carbon $occurredAt): string
    {
        return DB::transaction(function () use ($referenceTransactionId, $performedBy, $occurredAt) {

            $original = DB::table('transactions')
                ->where('id', $referenceTransactionId)
                ->lockForUpdate()
                ->first();

            if (!$original || $original->type !== 'sale') {
                throw new \DomainException('Only sale transactions can be voided.');
            }

            $alreadyVoided = DB::table('transactions')
                ->where('reference_transaction_id', $referenceTransactionId)
                ->where('type', 'void')
                ->lockForUpdate()
                ->exists();

            if ($alreadyVoided) {
                throw new \DomainException('Transaction already voided.');
            }

            $items = DB::table('transaction_items')
                ->where('transaction_id', $referenceTransactionId)
                ->lockForUpdate()
                ->get();

            DB::table('stock_batches')
                ->whereIn('id', $items->pluck('stock_batch_id'))
                ->lockForUpdate()
                ->get();

            DB::table('stocks')
                ->where('outlet_id', $original->outlet_id)
                ->whereIn('product_id', $items->pluck('product_id'))
                ->lockForUpdate()
                ->get();

            $voidId = (string) Str::uuid();

            DB::table('transactions')->insert([
                'id' => $voidId,
                'outlet_id' => $original->outlet_id,
                'cashier_id' => $performedBy,
                'type' => 'void',
                'reference_transaction_id' => $referenceTransactionId,
                'total_gross_snapshot' => bcmul($original->total_gross_snapshot, '-1', 2),
                'total_cost_snapshot' => bcmul($original->total_cost_snapshot, '-1', 2),
                'total_profit_snapshot' => bcmul($original->total_profit_snapshot, '-1', 2),
                'payment_method' => $original->payment_method,
                'occurred_at' => $occurredAt,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {

                DB::table('transaction_items')->insert([
                    'id' => (string) Str::uuid(),
                    'transaction_id' => $voidId,
                    'product_id' => $item->product_id,
                    'stock_batch_id' => $item->stock_batch_id,
                    'qty' => $item->qty,
                    'selling_price_snapshot' => $item->selling_price_snapshot,
                    'cost_price_snapshot' => $item->cost_price_snapshot,
                    'total_gross_snapshot' => bcmul($item->total_gross_snapshot, '-1', 2),
                    'total_cost_snapshot' => bcmul($item->total_cost_snapshot, '-1', 2),
                    'total_profit_snapshot' => bcmul($item->total_profit_snapshot, '-1', 2),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('stock_movements')->insert([
                    'id' => (string) Str::uuid(),
                    'product_id' => $item->product_id,
                    'outlet_id' => $original->outlet_id,
                    'stock_batch_id' => $item->stock_batch_id,

                    'direction' => 'IN',                      // karena void = barang balik
                    'qty' => $item->qty,                     // selalu positif
                    'cost_per_unit_snapshot' => $item->cost_price_snapshot,

                    'transaction_id' => $voidId,
                    'performed_by' => $performedBy,
                    'occurred_at' => $occurredAt,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('stock_batches')
                    ->where('id', $item->stock_batch_id)
                    ->increment('qty_remaining', $item->qty);

                DB::table('stocks')
                    ->where('product_id', $item->product_id)
                    ->where('outlet_id', $original->outlet_id)
                    ->increment('quantity_current', $item->qty);
            }

            return $voidId;
        });
    }
}
