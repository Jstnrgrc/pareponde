<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\InvokeController;
use App\Http\Controllers\LoginController;

// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/', fn() => redirect()->route('login'));

// Login Logic
Route::post('login',[LoginController::class,'login']);

// Logout
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Static Pages
//Route::get('/about', function () {
//    return view('about');
//})->name('about');

//Route::get('/contact', function () {
//    return view('contact');
//})->name('contact');
