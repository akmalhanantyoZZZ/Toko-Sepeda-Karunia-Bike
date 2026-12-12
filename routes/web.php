<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beli-sepeda', function () {
    return view('beli-sepeda');
});
