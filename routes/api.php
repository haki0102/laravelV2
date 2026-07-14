<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FileController;

// Ini route API kamu
Route::get('/files', [FileController::class, 'index']);