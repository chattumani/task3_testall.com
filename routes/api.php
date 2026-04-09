<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;

Route::post('/register', [LeadController::class, 'store']);