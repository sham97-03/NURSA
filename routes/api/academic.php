<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AcademicYearController;

Route::middleware([

    'auth:sanctum',

    'permission:manage_academic_structure'

])->prefix('academic')->group(function () {

    Route::post(
        '/academic-years',
        [AcademicYearController::class, 'store']
    );

});
