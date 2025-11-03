<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckoutController;

Route::post('/checkout/calculate', [CheckoutController::class, 'calculateTotal']);

