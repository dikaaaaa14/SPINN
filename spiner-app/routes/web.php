<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpinController;

// Spinner
Route::get('/', [SpinController::class, 'index']);
Route::post('/spin', [SpinController::class, 'spin']);
Route::get('/spin/count', [SpinController::class, 'count']);

// Results
Route::get('/results', [SpinController::class, 'results']);
Route::get('/spin/export', [SpinController::class, 'exportCsv']);

// Admin
Route::get('/admin', [SpinController::class, 'admin']);
Route::post('/admin/prizes', [SpinController::class, 'storePrize']);
Route::post('/admin/prizes/{prize}/update', [SpinController::class, 'updatePrize']);
Route::post('/admin/prizes/{prize}/delete', [SpinController::class, 'deletePrize']);
Route::post('/admin/reset', [SpinController::class, 'resetWinCount']);