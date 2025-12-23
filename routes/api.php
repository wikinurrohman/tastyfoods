<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BeritaApiController;
use App\Http\Controllers\Api\GaleriApiController;

Route::get('/berita', [BeritaApiController::class, 'index']);
Route::get('/berita/{id}', [BeritaApiController::class, 'show']);

Route::get('/galeri', [GaleriApiController::class, 'index']);
Route::get('/galeri/{id}', [GaleriApiController::class, 'show']);
