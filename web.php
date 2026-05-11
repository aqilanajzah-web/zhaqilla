<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BinController; // WAJIB ADA BARIS INI

Route::get('/', [BinController::class, 'index']);