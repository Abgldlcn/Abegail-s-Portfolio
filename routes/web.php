<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/resume', [PortfolioController::class, 'resume'])->name('portfolio.resume');
Route::post('/contact', [PortfolioController::class, 'storeContact'])->name('portfolio.contact');
