<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessSaleRequest;
use App\Http\Requests\VoidSaleRequest;
use App\Application\Sales\UseCases\ProcessSaleUseCase;
use App\Application\Sales\UseCases\VoidSaleUseCase;
use Carbon\Carbon;

final class SaleController extends Controller
{
    public function store(
        ProcessSaleRequest $request,
        ProcessSaleUseCase $useCase
    ) {
        $transactionId = $useCase->execute($request->toCommand());

        return response()->json([
            'transaction_id' => $transactionId
        ], 201);
    }

    public function void(
        string $id,
        VoidSaleRequest $request,
        VoidSaleUseCase $useCase
    ) {
        $voidTransactionId = $useCase->execute(
            referenceTransactionId: $id,
            performedBy: $request->cashier_id,
            occurredAt: Carbon::parse($request->occurred_at)
        );

        return response()->json([
            'transaction_id' => $voidTransactionId
        ], 201);
    }
}
