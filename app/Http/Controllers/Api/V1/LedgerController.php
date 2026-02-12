<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LedgerController extends Controller
{
    public function outletLedger(Request $request, string $id)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $transactions = DB::table('transactions')
            ->where('outlet_id', $id)
            ->when($from, fn($q) => $q->where('occurred_at', '>=', $from))
            ->when($to, fn($q) => $q->where('occurred_at', '<=', $to))
            ->orderBy('occurred_at')
            ->paginate(50);

        $trxIds = $transactions->pluck('id');

        $items = DB::table('transaction_items')
            ->whereIn('transaction_id', $trxIds)
            ->get()
            ->groupBy('transaction_id');

        $movements = DB::table('stock_movements')
            ->whereIn('transaction_id', $trxIds)
            ->orderBy('occurred_at')
            ->get()
            ->groupBy('transaction_id');

        $ledger = $transactions->map(function ($trx) use ($items, $movements) {
            return [
                'id' => $trx->id,
                'type' => $trx->type,
                'occurred_at' => $trx->occurred_at,
                'cashier_id' => $trx->cashier_id,
                'reference_transaction_id' => $trx->reference_transaction_id,
                'total_gross' => $trx->total_gross_snapshot,
                'total_cost' => $trx->total_cost_snapshot,
                'total_profit' => $trx->total_profit_snapshot,
                'items' => $items[$trx->id] ?? [],
                'stock_movements' => $movements[$trx->id] ?? [],
            ];
        });

        return response()->json([
            'outlet_id' => $id,
            'from' => $from,
            'to' => $to,
            'data' => $ledger,
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ]
        ]);
    }
}
