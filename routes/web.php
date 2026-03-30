<?php

use App\Http\Controllers\AudioController;
use App\Http\Controllers\DistanceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('user',UserController::class);
Route::get('/audio',[AudioController::class,'index'])->name('audio.index');
Route::post('/audio',[AudioController::class,'store'])->name('audio.upload');
Route::get('/distance',[DistanceController::class,'index'])->name('distance.index');
Route::post('/distance',[DistanceController::class,'calculate'])->name('distance.calculate');