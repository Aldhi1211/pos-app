<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\SaleController;
use App\Http\Controllers\Api\V1\CorrectionController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\LedgerController;

Route::prefix('v1')->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    Route::get('/transactions/{id}/timeline', [TransactionController::class, 'timeline']);
    Route::get('/transactions/{id}/impact', [TransactionController::class, 'impact']);
    Route::get('/outlets/{id}/ledger', [LedgerController::class, 'outletLedger']);

    Route::post('/sales', [SaleController::class, 'store']);
    Route::post('/sales/{id}/void', [SaleController::class, 'void']);
    Route::post('/transactions/{id}/corrections', [CorrectionController::class, 'store']);
});
