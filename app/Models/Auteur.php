<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Auteur extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'festivalbd.auteurs';
    protected $primaryKey = 'id_auteurs';
    public $timestamps = false;
    public static function getListeAuteurs(): Collection
    {
        return self::orderBy('nom')->get();
    }

    public static function ajouterAuteur(mixed $nom, mixed $prenom):self
    {
        $auteur = new self();
        $auteur->prenom = $prenom;
        $auteur->nom = $nom;
        $auteur->save();
        return $auteur;
    }
    public static function supprimerAuteur(int $id): int
    {
        return self::destroy($id);
    }
}
