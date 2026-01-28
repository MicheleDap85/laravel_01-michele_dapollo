<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/link1', function () {
    return view('link1');
});

Route::get('/link2', function () {
    return view('link2');
});
