<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;

Route::get('/', [PublicController::class, 'welcome'])->name('home');

Route::get('welcome', [PublicController::class, 'welcome'])->name('welcome');


Route::get('/articoli', [ArticleController::class, 'articles'])->name('articoli');


Route::get('/articles/detail/{name}', [ArticleController::class, 'articlesDetail'])->name('articlesDetail');

// Rotta GET per mostrare il form
Route::get('contactUs', function () {
    return view('components.contactUs');
})->name('contactUs.form');



Route::post('contactUs', [PublicController::class, 'contactUs'])->name('contactUs');


Route::get('/article/create', [ArticleController::class, 'create'])->name('articleCreate')->middleware('auth');

Route::post('/article/submit', [ArticleController::class, 'store'])->name('articleSubmit')->middleware('auth');