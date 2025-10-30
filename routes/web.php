<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\DemoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/demo', function () {
    return view('demo.demoForm');
})->name('demo.form');

Route::post('/demo', [DemoController::class, 'generatePdf'])->name('demo.generate');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->middleware('redirect.if.authenticated')
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/receipt', [ReceiptController::class, 'showForm'])->name('receipt.form');
    Route::post('/generate', [ReceiptController::class, 'generatePdf'])->name('receipt.e2Generate');
    
});

require __DIR__.'/auth.php';
