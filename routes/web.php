<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('home');
});

Route::get('/hello', [HomeController::class, 'index']);

Route::get('/studentform', function () {
    return view('studentform');
});

Route::post('/students', [StudentController::class, 'store']);

Route::get('/students', [StudentController::class, 'index']);

Route::get('/editstudent/{id}', [StudentController::class, 'edit']);

Route::post('/updatestudent/{id}', [StudentController::class, 'update']);
Route::get('/deletestudent/{id}', [StudentController::class, 'delete']);