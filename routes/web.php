<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
    Route::get('/why', function () {
        return view('why');
});

Route::get('/iphone', function () {
    return view('iphone');
});

Route::get('/iphone/compare', function () {
    return view('compare');
});

Route::get('/iphone/shop', function () {
    return view('shop');
});
