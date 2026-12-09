<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

class Auteur_Controller
{
    public function index(): View
    {
        $auteurs = Auteur::getListeAuteurs();

        return view('auteur', [
            'auteurs' => $auteurs,
        ]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
        ]);

        Auteur::ajouterAuteur(
            $validated['nom'],
            $validated['prenom']
        );

        return redirect('/auteurs');
    }

    public function delete(Request $request, int $id)
    {
        Auteur::supprimerAuteur($id);

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect('/auteurs');
    }
}
