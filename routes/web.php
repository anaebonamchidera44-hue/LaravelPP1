<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\gController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\userController;
use App\Models\Blog;
use Illuminate\Support\Facades\Route;


// Route::get('/h', [gController::class, 'dbCreate']);

// Route::get('/blog', [BlogController::class, 'show']);

Route::get('/Register', function () {
    return view('register');
});

// Route::get('/salvation',)


Route::post('/register', [StudentController::class, 'createStud'])->name('register');

Route::get('/', [StudentController::class, 'stud'])->name('pro');
Route::get('/edit/{id}', [StudentController::class, 'show']);
Route::post('/update/{id}', [StudentController::class, 'update']);
Route::post('/delete/{id}', [StudentController::class, 'delete']);







