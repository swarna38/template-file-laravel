<?php

use App\Http\Controllers\aboutUsController;
use App\Http\Controllers\contactController;
use App\Http\Controllers\homeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [homeController::class, 'index']);
Route::get('/about-us', [aboutUsController::class, 'index']);
Route::get('/contact', [contactController::class, 'index']);
