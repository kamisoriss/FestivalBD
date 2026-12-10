<?php

use App\Http\Controllers\Album_Controller;
use App\Http\Controllers\Auteur_Controller;
use App\Http\Controllers\Classement_Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('acceuil');
});
Route::get('/auteurs', [Auteur_Controller::class, 'index'])->name('auteurs');
Route::get('/album', [Album_Controller::class, 'index'])->name('album');
Route::post('/album', [Album_Controller::class, 'store']);
Route::post('/auteurs', [Auteur_Controller::class, 'store']);
Route::delete('/auteurs/{id}', [Auteur_Controller::class, 'delete'])->name('auteurs.delete');
Route::delete('/albums/{id}', [Album_Controller::class, 'delete'])->name('album.delete');
Route::get('/classement', [Classement_Controller::class, 'index'])->name('classement');
require __DIR__.'/auth.php';
