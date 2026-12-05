<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\gController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\userController;
use App\Mail\WelcomeEmail;
use App\Models\Blog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;


// Route::get('/h', [gController::class, 'dbCreate']);

// Route::get('/blog', [BlogController::class, 'show']);

Route::get('/Register', function () {
    return view('register');
});

// Route::get('/mail', function () {
//     return new WelcomeEmail; 
// });

Route::get('/mail', function(){
    try{
        Mail::to('anaebonamchidera800@gmail.com')->send(new WelcomeEmail);
        Log::info('Email successfully sent');
        return redirect()->back();
    }catch(Exception $e){
        Log::error('Error: '. $e->getMessage());
    }
})->name('welcome');

// Route::get('/salvation',)


Route::post('/register', [StudentController::class, 'createStud'])->name('register');

Route::get('/', [StudentController::class, 'stud'])->name('pro');
Route::get('/edit/{id}', [StudentController::class, 'show']);
Route::post('/update/{id}', [StudentController::class, 'update']);
Route::post('/delete/{id}', [StudentController::class, 'delete']);







