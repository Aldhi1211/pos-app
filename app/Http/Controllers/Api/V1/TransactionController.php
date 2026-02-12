<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('transactions')
            ->select([
                'id',
                'outlet_id',
                'cashier_id',
                'type',
                'payment_method',
                'total_gross_snapshot',
                'total_cost_snapshot',
                'total_profit_snapshot',
                'reference_transaction_id',
                'occurred_at',
                'created_at',
            ])
            ->orderByDesc('occurred_at');

        if ($request->filled('outlet_id')) {
            $query->where('outlet_id', $request->outlet_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type); // sale, void, correction
        }

        if ($request->filled('from')) {
            $query->where('occurred_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->where('occurred_at', '<=', $request->to);
        }

        $perPage = $request->integer('per_page', 20);

        return response()->json(
            $query->paginate($perPage)
        );
    }

    public function show(string $id)
    {
        $transaction = DB::table('transactions')
            ->where('id', $id)
            ->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $items = DB::table('transaction_items')
            ->where('transaction_id', $id)
            ->get();

        $movements = DB::table('stock_movements')
            ->where('transaction_id', $id)
            ->get();

        return response()->json([
            'transaction' => $transaction,
            'items' => $items,
            'stock_movements' => $movements,
        ]);
    }

    public function timeline(string $id)
    {
        // 1. Ambil transaksi utama
        $root = DB::table('transactions')->where('id', $id)->first();

        if (!$root) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        // 2. Ambil semua turunan: void + correction
        $related = DB::table('transactions')
            ->where('id', $id)
            ->orWhere('reference_transaction_id', $id)
            ->orderBy('occurred_at')
            ->get();

        $timeline = [];

        foreach ($related as $trx) {
            $items = DB::table('transaction_items')
                ->where('transaction_id', $trx->id)
                ->get();

            $timeline[] = [
                'id' => $trx->id,
                'type' => $trx->type, // sale | void | correction
                'occurred_at' => $trx->occurred_at,
                'cashier_id' => $trx->cashier_id,
                'total_gross' => $trx->total_gross_snapshot,
                'total_cost' => $trx->total_cost_snapshot,
                'total_profit' => $trx->total_profit_snapshot,
                'reference_transaction_id' => $trx->reference_transaction_id,
                'items' => $items,
            ];
        }

        return response()->json([
            'root_transaction_id' => $id,
            'timeline' => $timeline
        ]);
    }

    public function impact(string $id)
    {
        $transactions = DB::table('transactions')
            ->where('id', $id)
            ->orWhere('reference_transaction_id', $id)
            ->get();

        if ($transactions->isEmpty()) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $netGross = '0';
        $netCost = '0';
        $netProfit = '0';

        foreach ($transactions as $trx) {
            $netGross  = bcadd($netGross,  $trx->total_gross_snapshot, 2);
            $netCost   = bcadd($netCost,   $trx->total_cost_snapshot, 2);
            $netProfit = bcadd($netProfit, $trx->total_profit_snapshot, 2);
        }

        $itemImpacts = DB::table('transaction_items')
            ->select(
                'product_id',
                DB::raw('SUM(qty) as net_qty'),
                DB::raw('SUM(total_profit_snapshot) as net_profit')
            )
            ->whereIn('transaction_id', $transactions->pluck('id'))
            ->groupBy('product_id')
            ->get();

        return response()->json([
            'root_transaction_id' => $id,
            'net_gross' => $netGross,
            'net_cost' => $netCost,
            'net_profit' => $netProfit,
            'items' => $itemImpacts,
        ]);
    }
}
