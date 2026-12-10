<?php

use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\SearchDemoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');
Route::view('/demo', 'demo')->name('demo');
Route::get('/demo/search/{runtime}', SearchDemoController::class)
    ->whereIn('runtime', ['php', 'rust'])
    ->middleware('throttle:90,1,oxidize-search-demo')
    ->name('demo.search');

Route::get('/blog/{post}', BlogPostController::class)->name('blog.show');

Route::prefix('docs')->name('docs.')->group(function () {
    Route::get('/', [DocumentationController::class, 'show'])->name('index');
    Route::get('/search', [DocumentationController::class, 'search'])->name('search');
    Route::get('/{page}', [DocumentationController::class, 'show'])->name('show');
});
