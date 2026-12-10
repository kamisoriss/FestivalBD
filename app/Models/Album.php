<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

class Album extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'festivalbd.albums';
    protected $primaryKey = 'id_albums';
    public $timestamps = false;

    public static ?string $lastError = null;
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Auteur::class, 'id_auteur', 'id_auteurs');
    }

    public static function getListeAlbum(): Collection
    {
        self::$lastError = null;

        try {
            return self::with('auteur')->orderBy('titre')->get();
        } catch (QueryException) {
            self::$lastError = 'Erreur de connexion, vérifiez votre connexion internet : ';

            return collect();
        }
    }

    public static function ajouterAlbum(string $titre, string $dateParution,string $nomAuteur): ?self
    {
        self::$lastError = null;

        try {
            $auteur = Auteur::whereRaw('LOWER(nom) = ?', [mb_strtolower(trim($nomAuteur))])->first();

            if (!$auteur) {
                self::$lastError = "Aucun auteur trouvé avec le nom « {$nomAuteur} ».";

                return null;
            }
            $album = new self();
            $album->titre = $titre;
            $album->date_parution = $dateParution;
            $album->id_auteur = $auteur->id_auteurs;
            $album->save();

            return $album;
        } catch (QueryException $e) {
            self::$lastError = 'Erreur lors de l’ajout, vérifiez votre connexion internet : '. $e->getMessage();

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
