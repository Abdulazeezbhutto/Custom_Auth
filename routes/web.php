<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Middleware\logincheck;

Route::get('/', function () {
    return view('welcome');
});


// Login ----------------------------------------------------------------------

Route::get('/login', function () {
    return view('login_form');
});


// Register ----------------------------------------------------------------------------------

Route::get('/register', function () {
    return view('register_form');
});

// dashboard -----------------------------------------------------

Route::get('/dashboard', [UserController::class, 'dashboard'])->middleware(logincheck::class);
Route::post("/login",[LoginController::class, "login"]);
Route::post('/register',[RegisterController::class, "register"]);
Route::get("/logout",[LoginController::class, "logout"]);
