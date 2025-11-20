<?php

use App\Http\Controllers\MpesaController;
use Illuminate\Support\Facades\Route;

// Route::get('index', MpesaController::class . 'index')->name('payments.index');

Route::resource('payments', MpesaController::class)->names([
    'index' => 'payments.index'
]);