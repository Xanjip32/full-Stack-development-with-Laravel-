<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// use Laravel\Mcp\Request;
// use App\Models\Course;
// use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('courses', [CourseController::class, 'index']);
Route::get('/courses/create', [CourseController::class, 'create']);
Route::post('/save-course', [CourseController::class, 'store']);
Route::get('courses/edit/{id}', [CourseController::class, 'edit']);
Route::put('/courses/update/{id}', [CourseController::class, 'update']);
Route::delete('/courses/delete/{id}', [CourseController::class, 'delete']);

// routes for admissjion
Route::get('admission', [AdmissionController::class, 'index']);
Route::get('/admission/create', [AdmissionController::class, 'create']);
Route::post('/save-admission', [AdmissionController::class, 'store']);
Route::get('admission/edit/{id}', [AdmissionController::class, 'edit']);
Route::put('/admission/update/{id}', [AdmissionController::class, 'update']);
Route::delete('/admission/delete/{id}', [AdmissionController::class, 'delete']);
