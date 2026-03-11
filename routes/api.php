<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

// Route personnalisée pour marquer un emprunt comme rendu
Route::patch('/loans/{id}/return', [LoanController::class, 'returnLoan']);

// Routes classiques pour le CRUD de l'API (GET, POST, PUT, DELETE)
Route::apiResource('loans', LoanController::class);