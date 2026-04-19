<?php

use App\Http\Controllers\Api\UkurController;
use Illuminate\Support\Facades\Route;

Route::post('/ukur', [UkurController::class, 'store']);
