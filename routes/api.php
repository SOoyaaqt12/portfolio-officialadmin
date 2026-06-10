<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rute bawaan Laravel Sanctum (biarkan saja)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Jalur API untuk Next.js mengambil data Portofolio Anda
Route::get('/projects', [PortfolioController::class, 'getProjects']);
Route::get('/certificates', [PortfolioController::class, 'getCertificates']);
Route::get('/blogs', [PortfolioController::class, 'getBlogs']);

// Jalur API untuk menerima pesan dari form kontak Next.js
Route::post('/contact', [PortfolioController::class, 'sendMessage']);