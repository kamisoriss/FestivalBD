<?php

use App\Http\Controllers\Album_Controller;
use App\Http\Controllers\Auteur_Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('acceuil');
});
Route::get('/auteurs', [Auteur_Controller::class, 'index'])->name('auteurs');
Route::get('/album', [Album_Controller::class, 'index'])->name('album');


require __DIR__.'/auth.php';
