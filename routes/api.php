<?php

use App\Http\Controllers\Api\V1\SchoolYearController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('/v1/schoolyears')
    ->controller(SchoolYearController::class)->group(function () {
        Route::post('/', 'store');
        Route::get('/', 'index');
        Route::get('/{schoolYear}', 'show');
        Route::put('/{schoolYear}', 'update');
        Route::delete('/{schoolYear}', 'delete');
    });
