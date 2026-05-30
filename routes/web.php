<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerVue;
use App\Http\Controllers\MarkController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/student_log', function () {
    return view('parent_filee');
});

Route::get('/employees', [ControllerVue::class, 'index']);
Route::post('/employees-in', [ControllerVue::class, 'store']);
Route::put('/employees/{id}', [ControllerVue::class, 'update']);
Route::delete('/employees-del/{id}', [ControllerVue::class, 'destroy']);

Route::view('/student_log', 'app');
Route::view('/marks', 'app');

Route::post('/std-marks', [MarkController::class, 'store']);
// Route::view('/{any}', 'app')->where('any', '.*');