<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/welcome1', function () {
    return view('welcome1');
});

Route::get('/startmembaca', function () {
    return view('startmembaca');
});