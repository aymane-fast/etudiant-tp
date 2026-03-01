<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EtudiantController;

// Route::apiResource('etudiants', EtudiantController::class);

Route::get('etudiants', [EtudiantController::class, 'index']); 
Route::get('etudiants/{id}', [EtudiantController::class, 'show']);