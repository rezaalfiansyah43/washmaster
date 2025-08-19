<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
Route::get('/', function () {
    return view('index');
})->name('index');


Route::resource('siswa', SiswaController::class);


// Tanpa login dan tanpa role
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/user/dashboard', function () {
    return view('users.dashboard');
})->name('user.dashboard');

