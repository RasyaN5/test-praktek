<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::resource('barang',BarangController::class);

Route::middleware('auth:sanctum')->group(function(){
});