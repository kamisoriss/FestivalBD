<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Auteur;
use Illuminate\View\View;
use Illuminate\Http\Request;

class Auteur_Controller
{
    public function index(): View
    {
        $auteurs = Auteur::getListeAuteurs();

        return view('auteur', [
            'auteurs' => $auteurs,
            'erreurDb' => Auteur::$lastError,

        ]);
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
    {
        $validated = $request->validate([
            'nom' => ['nullable', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
        ]);

        $nomClean = isset($validated['nom']) ? mb_strtolower(trim($validated['nom'])) : null;
        $prenomClean = mb_strtolower(trim($validated['prenom']));

        $existant = Auteur::whereRaw('LOWER(TRIM(prenom)) = ?', [$prenomClean])
            ->when(
                $nomClean !== null && $nomClean !== '',
                fn ($query) => $query->whereRaw('LOWER(TRIM(nom)) = ?', [$nomClean]),
                fn ($query) => $query->whereNull('nom')
            )
            ->first();

        if ($existant) {
            return redirect('/auteurs')->with('erreurDb', 'Cet auteur existe déjà.');
        }

        $auteur = Auteur::ajouterAuteur(
            $validated['nom'] ?? null,
            $validated['prenom']
        );

        if (!$auteur || Auteur::$lastError) {
            return redirect('/auteurs')->with(
                'erreurDb',
                Auteur::$lastError ?? 'Impossible d’ajouter l’auteur, vérifiez votre connexion.'
            );
        }

        return redirect('/auteurs');
    }

    public function delete(Request $request, int $id)
    {
        $deleted = Auteur::supprimerAuteur($id);

        if (Auteur::$lastError) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => Auteur::$lastError,
                ], 500);
            }

            return redirect('/auteurs')->with('erreurDb', Auteur::$lastError);
        }

        if ($deleted === 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Aucun auteur supprimé.',
                ], 404);
            }

            return redirect('/auteurs');
        }

        if ($request->expectsJson()) {
            return response()->noContent();
        }

        return redirect('/auteurs');
    }
}
