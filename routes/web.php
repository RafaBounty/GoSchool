<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnakController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/anak', fn() => view('anak.index'));
Route::get('/anak/create', fn() => view('anak.create'));

Route::get('/paket', fn() => view('paket.index'));

Route::get('/driver', fn() => view('driver.index'));