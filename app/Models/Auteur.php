<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Auteur extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'festivalbd.auteurs';
    protected $primaryKey = 'id_auteurs';
    public $timestamps = false;

    public static ?string $lastError = null;

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class, 'id_auteur', 'id_auteurs');
    }

    public static function getListeAuteurs(): Collection
    {
        self::$lastError = null;

        try {
            return self::withCount('albums as nbalbum')
                ->orderBy('nom')
                ->get();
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

    public static function ajouterAuteur(mixed $nom, mixed $prenom): ?self
    {
        self::$lastError = null;

        try {
            $auteur = new self();
            $auteur->nom = $nom;
            $auteur->prenom = $prenom;
            $auteur->save();

            return $auteur;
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

    public static function supprimerAuteur(int $id): int
    {
        self::$lastError = null;

        try {
            return DB::transaction(function () use ($id) {
                $auteur = self::find($id);

                if (!$auteur) {
                    return 0;
                }

                $auteur->albums()->delete();

                return $auteur->delete() ? 1 : 0;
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
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
    public static function lesPlusPopulaires(int $n = 5): Collection
    {
        self::$lastError = null;

        try {
            return self::query()
                ->select('festivalbd.auteurs.*')
                ->selectRaw('COUNT(festivalbd.album_visiteur.id_album_visiteur) as nb_likes')
                ->leftJoin('festivalbd.albums', 'festivalbd.albums.id_auteur', '=', 'festivalbd.auteurs.id_auteurs')
                ->leftJoin('festivalbd.album_visiteur', 'festivalbd.album_visiteur.id_album', '=', 'festivalbd.albums.id_albums')
                ->groupBy('festivalbd.auteurs.id_auteurs')
                ->orderByDesc('nb_likes')
                ->limit($n)
                ->get();
        } catch (QueryException $e) {
            $sqlState = $e->errorInfo[0] ?? null;
            $previousMessage = $e->getPrevious()?->getMessage() ?? $e->getMessage();

            $estErreurConnexion = (is_string($sqlState) && str_starts_with($sqlState, '08'))
                || preg_match('/connection refused|could not translate host name|server closed the connection|network is unreachable|timed out/i', $previousMessage);

            self::$lastError = $estErreurConnexion
                ? 'Erreur de connexion, vérifiez votre connexion internet.'
                : 'Erreur SQL lors du calcul des auteurs populaires : ' . $previousMessage;

            return collect();
        }
    }
}
