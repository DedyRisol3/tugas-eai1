<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kintil', function () {
    return response()->json([
        'success' => 'Mantap'
    ]);
});
