<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/blogs/create', [BlogController::class, 'create'])
    ->name('blogs.create');

Route::post('/blogs', [BlogController::class, 'store'])
    ->name('blogs.store');

Route::get('/blogs', [BlogController::class,'index'])->name('blogs.index');
Route::get('/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
Route::resource('blogs', BlogController::class);
Route::put('/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
Route::get ('/blogs/{blog}', [BlogController::class,'show'])->name('blogs.show');