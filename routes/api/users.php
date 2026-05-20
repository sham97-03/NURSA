<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

Route::middleware([
    'auth:sanctum'
])->prefix('users')->group(function () {

    Route::post(
        '/employees',
        [UserController::class, 'storeEmployee']
    );

});
