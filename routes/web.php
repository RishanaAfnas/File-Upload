<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ImageController::class, 'index'])->name('home'); 
Route::post('/upload-image', [ImageController::class, 'store'])->name('image.upload');
Route::get('/list-images', [ImageController::class, 'list'])->name('image.list');