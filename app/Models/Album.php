<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? null;
            $previousMessage = $e->getPrevious()?->getMessage() ?? $e->getMessage();

            $estErreurConnexion = (is_string($sqlState) && str_starts_with($sqlState, '08'))
                || preg_match('/connection refused|could not translate host name|server closed the connection|network is unreachable|timed out/i', $previousMessage);

            self::$lastError = $estErreurConnexion
                ? 'Erreur de connexion, vérifiez votre connexion internet.'
                : 'Erreur SQL lors du chargement : ' . $previousMessage;

            return collect();
        }
    }

    public static function ajouterAlbum(string $titre, string $dateParution, string $prenomAuteur): ?self
    {
        self::$lastError = null;

        try {
            $auteur = Auteur::whereRaw('LOWER(prenom) = ?', [mb_strtolower(trim($prenomAuteur))])->first();

            if (!$auteur) {
                self::$lastError = "Aucun auteur trouvé avec le prénom « {$prenomAuteur} ».";

                return null;
            }

            $album = new self();
            $album->titre = $titre;
            $album->date_parution = $dateParution;
            $album->id_auteur = $auteur->id_auteurs;
            $album->save();

            return $album;
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? null;
            $previousMessage = $e->getPrevious()?->getMessage() ?? $e->getMessage();

            $estErreurConnexion = (is_string($sqlState) && str_starts_with($sqlState, '08'))
                || preg_match('/connection refused|could not translate host name|server closed the connection|network is unreachable|timed out/i', $previousMessage);

            self::$lastError = $estErreurConnexion
                ? 'Erreur de connexion, vérifiez votre connexion internet.'
                : 'Erreur SQL lors de l’ajout : ' . $previousMessage;

            return null;
        }
    }

    public static function supprimerAlbum(int $id): int
    {
        self::$lastError = null;

        try {
            return DB::transaction(function () use ($id) {
                $album = self::find($id);

                if (!$album) {
                    return 0;
                }

                return $album->delete() ? 1 : 0;
            });
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? null;
            $previousMessage = $e->getPrevious()?->getMessage() ?? $e->getMessage();

            $estErreurConnexion = (is_string($sqlState) && str_starts_with($sqlState, '08'))
                || preg_match('/connection refused|could not translate host name|server closed the connection|network is unreachable|timed out/i', $previousMessage);

            self::$lastError = $estErreurConnexion
                ? 'Erreur de connexion, vérifiez votre connexion internet.'
                : 'Erreur SQL lors de la suppression : ' . $previousMessage;

            return 0;
        }
    }
}
