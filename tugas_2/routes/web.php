<?php

use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortofolioController::class, 'index'])->name('portfolio.index');
Route::get('/contact', [PortofolioController::class, 'contact'])->name('portfolio.contact');
