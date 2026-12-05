<?php

use App\Http\Controllers\API\StudController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(StudController::class)
->group(function(){
    Route::get('/', 'Api');
    Route::put('/register', 'CreateApi');
    Route::get('/edit/{id}', 'edit');
    Route::put('/edit/{id}', 'update');
    Route::delete('/delete/{id}', 'delete');
});