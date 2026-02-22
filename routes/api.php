<?php

use App\Http\Controllers\Api\V1\Core\Auth\LoginController;
use App\Http\Controllers\Api\V1\Core\Auth\RegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->group(function () {
        Route::middleware('guest')->group(function () {
            Route::post('/register', [RegistrationController::class, 'store']);
            Route::post('/login', [LoginController::class, 'store']);
        });

        Route::middleware(['auth:sanctum','tenant.resolve'])
            ->group(function(){
                Route::get('/me',[]);
            });
    });
