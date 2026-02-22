<?php

use App\Http\Controllers\Api\V1\Core\Auth\RegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health-check', function (Request $request) {
    return response()->json([
        'error' => false,
        'message' => 'Request completed successfully',
        'time'=> now()->toDateTimeString()
    ]);
});

Route::prefix('v1')
        ->group(function(){
            Route::middleware('guest')->group(function(){
                Route::post('/register',[RegistrationController::class, 'store']);
            });
        });