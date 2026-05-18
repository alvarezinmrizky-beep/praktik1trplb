<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about',['nama'=>"Muhammad Rizky Alvarezi Nasiub"], ['hobi'=>"Bermain Volly Ball"]);
});

Route::get('/todolist', function () {
    return view('todolist');
});

Route::get('/tess', function () {
    return view('tess');
});

Route::get('/notes', function () {
    return view('notes');
});