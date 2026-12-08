<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\GalleryController;

// Route login
Route::post('/login', [AuthController::class, 'login']);

// Route logout dan me hanya dapat diakses oleh pengguna yang sudah login
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Menu
    Route::apiResource('menus', MenuController::class);

    // Contact
    Route::get('/contacts/unread-count', [ContactController::class, 'unreadCount']);
    Route::patch('/contacts/{contact}/read', [ContactController::class, 'markRead']);
    Route::apiResource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);

    // News
    Route::apiResource('news', NewsController::class);

    // Gallery
    Route::apiResource('galleries', GalleryController::class);
});
