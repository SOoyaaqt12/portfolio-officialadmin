<?php

use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\AiContextController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rute bawaan Laravel Sanctum (biarkan saja)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Jalur API RESTful teroptimasi untuk n8n dan Frontend
Route::apiResource('projects', ProjectController::class)->only(['index', 'show']);
Route::apiResource('certificates', CertificateController::class)->only(['index', 'show']);
Route::apiResource('blogs', BlogController::class)->only(['index', 'show']);

// Jalur khusus AI Context
Route::get('ai-context', [AiContextController::class, 'index']);

// Jalur API untuk menerima pesan dari form kontak Next.js (tetap menggunakan PortfolioController)
Route::post('/contact', [PortfolioController::class, 'sendMessage']);