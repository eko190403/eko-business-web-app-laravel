<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\ChatApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Appointments API
    Route::prefix('appointments')->name('api.appointments.')->group(function () {
        Route::get('/', [AppointmentApiController::class, 'index']);
        Route::post('/', [AppointmentApiController::class, 'store']);
        Route::get('/{appointment}', [AppointmentApiController::class, 'show']);
        Route::put('/{appointment}', [AppointmentApiController::class, 'update']);
        Route::delete('/{appointment}', [AppointmentApiController::class, 'destroy']);
    });
    
    // Chat API
    Route::prefix('chat')->name('api.chat.')->group(function () {
        Route::get('/conversations', [ChatApiController::class, 'conversations']);
        Route::post('/conversations', [ChatApiController::class, 'createConversation']);
        Route::get('/conversations/{conversation}/messages', [ChatApiController::class, 'messages']);
        Route::post('/conversations/{conversation}/messages', [ChatApiController::class, 'sendMessage']);
    });
});
