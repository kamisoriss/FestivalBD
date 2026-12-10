<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class Album_Controller
{
    public function index()
    {
        $albums = Album::getListeAlbum();

        return view('album', [
            'albums' => $albums,
            'erreurDb' => Album::$lastError,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titrealbum' => ['required', 'string', 'max:255'],
            'dateparu' => ['required', 'date'],
            'auteur' => ['required', 'string', 'max:255'],
        ]);

        $album = Album::ajouterAlbum(
            $validated['titrealbum'],
            $validated['dateparu'],
            $validated['auteur']
        );

        if (!$album || Album::$lastError) {
            return redirect('/album')->with('erreurDb', Album::$lastError ?? 'Impossible d’ajouter l’album vérifier votre connexion internet.');
        }

        return redirect('/album');
    }

    public function delete(Request $request, int $id)
    {
        $deleted = Album::supprimerAlbum($id);
        if ($request->expectsJson()) {
            if (Album::$lastError) {
                return response()->json([
                    'message' => Album::$lastError,
                ], 500);
            }

            return response()->noContent();
        }

        if (Album::$lastError) {
            return redirect('/album')->with('erreurDb', Album::$lastError);
        }

        return redirect('/album');
    }
}
