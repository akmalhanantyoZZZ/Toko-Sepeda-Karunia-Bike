<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beli-sepeda', function () {
    return view('beli-sepeda');
});

Route::get('/beli-aksesori', function () {
    return view('beli-aksesori');
});

Route::get('/aksesori', function () {
    return view('beli-aksesori');
});

Route::get('/sewa-sepeda', function () {
    return view('sewa-sepeda');
});

Route::get('/servis', function () {
    return view('servis-sepeda');
});

Route::get('/aksesori-hal2', function () {
    return view('beli-aksesori-hal2');
});

Route::get('/detail-aksesori', function () {
    return view('detail-aksesori');
});