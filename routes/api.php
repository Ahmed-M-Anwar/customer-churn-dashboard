<?php

use Illuminate\Support\Facades\Route; // Defines API routes.
use App\Http\Controllers\Api\DashboardController; // Dashboard statistics endpoint.

Route::get('/dashboard', DashboardController::class);
