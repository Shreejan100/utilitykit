<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageToolController;
use App\Http\Controllers\PdfToolController;

// Simple test route
Route::get('/test', function () {
    return response()->json(['message' => 'API routes are working!', 'gd_loaded' => extension_loaded('gd')]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Image Tool Routes
Route::post('/image/compress', [ImageToolController::class, 'compressImage']);
Route::post('/image/resize', [ImageToolController::class, 'resizeImage']);
Route::post('/image/convert', [ImageToolController::class, 'convertImage']);
Route::post('/image/crop', [ImageToolController::class, 'cropImage']);
Route::post('/image/watermark', [ImageToolController::class, 'addWatermark']);

// PDF Tool Routes
Route::post('/pdf/to-word', [PdfToolController::class, 'pdfToWord']);
Route::post('/pdf/word-to-pdf', [PdfToolController::class, 'wordToPdf']);
