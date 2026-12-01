<?php

use App\Http\Controllers\DocumentationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::prefix('docs')->name('docs.')->group(function () {
    Route::get('/', [DocumentationController::class, 'show'])->name('index');
    Route::get('/search', [DocumentationController::class, 'search'])->name('search');
    Route::get('/{page}', [DocumentationController::class, 'show'])->name('show');
});
