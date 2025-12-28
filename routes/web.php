<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use Monolog\Handler\GelfHandler;

Route::get('/', [ PublicController::class, 'homepage'])->name('home');

// ArticleController

Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
Route::Post('/article/store', [ArticleController::class, 'store'])->name('article.store');
Route::get('/article/index', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/show{article}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/article/edit{article}', [ArticleController::class, 'edit'])->name('article.edit');
Route::put('/article/update/{article}', [ArticleController::class, 'update'])->name('article.update');
Route::delete('/article/destroy/{article}', [ArticleController::class, 'destroy'])->name('article.destroy');

// GENRE

Route::get('/genre/create', [GenreController::class, 'create'])->name('genre.create');
Route::Post('/genre/create/submit', [GenreController::class, 'store'])->name('genre.submit');
Route::get('/genre/index', [GenreController::class, 'index'])->name('genre.index');
Route::get('/genre/show/{genre}', [GenreController::class, 'show'])->name('genre.show');

