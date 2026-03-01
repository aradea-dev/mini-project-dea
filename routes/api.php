<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Admin\ContactController As AdminContactController;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route untuk dapat Token
Route::post('/login', [AuthController::class, 'login']);

// Route yang diproteksi (Hanya yang punya Token yang bisa lewat)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/contacts', [AdminContactController::class, 'indexApi']);
});


