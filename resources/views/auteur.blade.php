@extends('layouts.app')
@section('title', 'FESTIVAL BD-AUTEUR')

@section('content')
    @vite(['resources/css/auteur.css','resources/js/auteurs.js'])
    <h1>FESTIVAL BD- AUTEUR</h1>
    <p>Bienvenue sur la page des auteurs</p>
    @php($messageErreur = $erreurDb ?? session('erreurDb'))

    @if ($messageErreur)
        <div style="padding: 10px 14px; margin: 12px 0; border: 1px solid #dc2626; background: #fee2e2; color: #991b1b; border-radius: 6px;">
            {{ $messageErreur }}
        </div>
    @endif
    @if ($auteurs->isEmpty())
        <p>Aucun auteur trouvé en base.</p>
    @else
        <table class="table-auteurs">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Nombre album</th>
                <th class="col-action"></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($auteurs as $auteur)
                <tr>
                    <td>{{ $auteur->nom }}</td>
                    <td>{{ $auteur->prenom }}</td>
                    <td>{{ $auteur->nbalbum }}</td>
                    <td class="col-action">
                        <button
                            type="button"
                            class="btn-supprimer"
                            data-id="{{ $auteur->id_auteurs }}"
                            title="Supprimer {{ $auteur->prenom }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M7,21q-0.82,0-1.41-0.59T5,19V6H4V4H9V3h6V4h5V6H19V19q0,0.82-0.59,1.41T17,21H7ZM17,6H7V19H17V6ZM9,17h2V8H9v9Zm4,0h2V8H13v9ZM7,6V19V6Z"/>
                            </svg>
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <form method="post" action="{{ route('auteurs') }}">
        @csrf
        <label><input name="prenom" type="text">prenom</label>
        <label><input name="nom" type="text">nom</label>
        <input type="submit" name="addauteur">
    </form>
@endsection
