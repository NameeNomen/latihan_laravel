<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return "hello word dari laravel";
});
Route::get('/nama', function () {
    return "nama saya fatimah";
});

