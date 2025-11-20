<?php

use Illuminate\Support\Facades\Route;

Route::get('initiatePayment', [App\Http\Controllers\PaymentController::class, 'initiatePayment']);