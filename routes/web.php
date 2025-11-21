<?php

use App\Http\Controllers\MpesaController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Route::get('index', MpesaController::class . 'index')->name('payments.index');

Route::resource('payments', MpesaController::class)->names([
    'index' => 'payments.index'
]);

Route::get('/initiatePayment', [PaymentController::class, 'initiatePayment'])
   ->name('initiatePayment');

Route::post('/initiatePayment', [PaymentController::class, 'initiatePayment'])
    ->name('initiatePayment');
    
Route::post('/payment/callback', [PaymentController::class, 'handleCallback'])
    ->name('payment.callback');