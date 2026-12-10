@extends('layouts.app')
@section('title', 'FESTIVAL BD')

@section('content')
    <h1>FESTIVAL INTERNATIONAL DE LA BANDE DESSINÉE</h1>
    <p>
        Bienvenue sur l’application de gestion du festival de bande dessinée (BTS SIO SLAM — 2026–2027).
        Retrouvez ici le suivi des auteurs et des albums afin d’exploiter les préférences des visiteurs
        (badges et albums aimés en prévente) et d’organiser les séances de dédicace aux meilleurs créneaux.
    </p>

    <div class="accueil-actions">
        <a href="{{ route('auteurs') }}" class="nav-link">Gérer les auteurs</a>
        <a href="{{ route('album') }}" class="nav-link">Gérer les albums</a>
    </div>
@endsection
