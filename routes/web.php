<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('acceuil');
});

require __DIR__.'/auth.php';
