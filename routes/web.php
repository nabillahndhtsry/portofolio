<?php

declare(strict_types=1);

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/profile', [PortfolioController::class, 'profile'])->name('profile');
Route::post('/profile/inquiry', [PortfolioController::class, 'submitInquiry'])->name('profile.inquiry');
Route::get('/works', [PortfolioController::class, 'works'])->name('works');
Route::get('/works/{slug}', [PortfolioController::class, 'showWork'])->name('works.show');
