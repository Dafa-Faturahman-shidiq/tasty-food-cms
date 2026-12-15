<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\CompanyProfileController;

Route::name('api.')->group(function () {

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::apiResource('menus', MenuController::class);

        Route::get('/contacts/unread-count', [ContactController::class, 'unreadCount']);
        Route::patch('/contacts/{contact}/read', [ContactController::class, 'markRead']);
        Route::apiResource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);

        Route::apiResource('news', NewsController::class);
        Route::apiResource('galleries', GalleryController::class);

        Route::get('/company-profile', [CompanyProfileController::class, 'show']);
        Route::put('/company-profile', [CompanyProfileController::class, 'update']);
    });
});
