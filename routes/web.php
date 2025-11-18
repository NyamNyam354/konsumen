<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KonsumenController;

// Route::get('/', function () {
//     return view('welcome');

Route::get('/', function () {
    return redirect()->route('konsumen.index');
});

Route::resource('konsumen', KonsumenController::class)->parameters([
    'konsumen' => 'konsumen'
]);