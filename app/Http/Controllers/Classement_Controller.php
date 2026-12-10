<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Classement_Controller
{
    public function index(Request $request): View
    {
        $limite = (int) $request->query('n', 5);
        $limite = max(1, min($limite, 50));

        $auteurs = Auteur::lesPlusPopulaires($limite);

        return view('classement', [
            'auteurs' => $auteurs,
            'erreurDb' => Auteur::$lastError,
            'limite' => $limite,
        ]);
    }
}
