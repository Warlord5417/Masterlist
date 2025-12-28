<?php

use App\Http\Controllers\Api\V1\CadetController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\EnrollmentController;
use App\Http\Controllers\Api\V1\SchoolYearController;
use App\Http\Controllers\Api\V1\SemesterController;
use App\Http\Controllers\Api\V1\SemesterOfferingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('/v1/schoolyears')
    ->controller(SchoolYearController::class)
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/', 'index');
        Route::get('/{schoolYear}', 'show');
        Route::put('/{schoolYear}', 'update');
        Route::delete('/{schoolYear}', 'delete');
    });

Route::prefix('/v1/schoolyears/{schoolYear}/semesters')
    ->controller(SemesterController::class)
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/{semesterId}', 'show');
        Route::get('/', 'index');
        Route::put('/{semesterId}', 'update');
        Route::delete('/{semesterId}', 'delete');
    });

Route::prefix('/v1/courses')
    ->controller(CourseController::class)
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/', 'index');
        Route::get('/{course}', 'show');
        Route::put('/{course}', 'update');
        Route::delete('/{course}', 'delete');
    });

Route::prefix('/v1/semesters/{semester}/offerings')
    ->controller(SemesterOfferingController::class)
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/{offeringId}', 'show');
        Route::get('/', 'index');
        Route::put('/{offeringId}', 'update');
        Route::delete('/{offeringId}', 'delete');
    });

Route::prefix('/v1/cadets')
    ->controller(CadetController::class)
    ->group(function () {
        Route::post('/', 'store');
        Route::get('/{cadet}', 'show');
        Route::get("/", 'index');
        Route::put('/{cadet}', 'update');
        Route::delete('/{cadet}', 'delete');
    });

Route::prefix('/v1/cadets/{cadet}/enrollments')
    ->controller(EnrollmentController::class)
    ->group(function () {
        Route::post('/', 'store');
    });
