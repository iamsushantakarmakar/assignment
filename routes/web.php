<?php

use App\Http\Controllers\AudioController;
use App\Http\Controllers\DistanceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::resource('users', UserController::class);
Route::get('users-export/csv', [UserController::class, 'exportCsv'])->name('users.export');

//Audio Length
Route::post('/audio-length', [AudioController::class, 'getAudioLength']);
Route::view('/audio', 'audio')->name('audio');

//Distance
Route::view('/distance', 'distance')->name('distance');
Route::post('/calculate-distance', [DistanceController::class, 'calculate'])->name('distance.calculate');
