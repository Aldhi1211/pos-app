<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Dashboard');
})->name('dashboard');

Route::get('/sales', function () {
    return Inertia::render('Sales/Create');
})->name('sales.create');

Route::get('/transactions', function () {
    return Inertia::render('Transactions/Index');
})->name('transactions.index');

Route::get('/transactions/{id}', function (string $id) {
    return Inertia::render('Transactions/Show', [
        'id' => $id,
    ]);
})->name('transactions.show');

Route::get('/outlets/{id}/ledger', function (string $id) {
    return Inertia::render('Outlets/Ledger', [
        'id' => $id,
    ]);
})->name('outlets.ledger');
