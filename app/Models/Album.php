<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class Album extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'festivalbd.albums';
    protected $primaryKey = 'id_albums';
    public $timestamps = false;

    public static ?string $lastError = null;

    public static function getListeAlbum(): Collection
    {
        self::$lastError = null;

        try {
            return self::orderBy('titre')->get();
        } catch (QueryException) {
            self::$lastError = 'Erreur de connexion, vérifiez votre connexion internet : ';

            return collect();
        }
    }

    public static function ajouterAlbum(string $titre, string $dateParution): ?self
    {
        self::$lastError = null;

        try {
            $album = new self();
            $album->titre = $titre;
            $album->date_parution = $dateParution;
            $album->save();

            return $album;
        } catch (QueryException) {
            self::$lastError = 'Erreur lors de l’ajout, vérifiez votre connexion internet : ';

            return null;
        }
    }

    public static function supprimerAlbum(int $id): int
    {
        self::$lastError = null;

        try {
            return self::destroy($id);
        } catch (QueryException) {
            self::$lastError = 'Erreur lors de la suppression, vérifiez votre connexion internet : ';

            return 0;
        }
    }
}
