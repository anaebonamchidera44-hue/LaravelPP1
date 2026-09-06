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
    Route::post('/register', 'CreateApi');
    Route::get('/edit/{id}', 'edit');
    Route::post('/edit/{id}', 'update');
    Route::post('delete/{id}', 'delete');
});