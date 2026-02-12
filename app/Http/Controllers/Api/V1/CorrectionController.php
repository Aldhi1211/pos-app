<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Application\Sales\UseCases\CorrectTransactionUseCase;
use App\Http\Requests\CorrectTransactionRequest;
use Carbon\Carbon;
final class CorrectionController extends Controller
{
    public function store(
        string $id,
        CorrectTransactionRequest $request,
        CorrectTransactionUseCase $useCase
    ) {
        $correctionId = $useCase->execute(
            referenceTransactionId: $id,
            lines: $request->lines,
            performedBy: $request->user_id,
            occurredAt: new Carbon($request->occurred_at)
        );

        return response()->json(['transaction_id' => $correctionId], 201);
    }
}
