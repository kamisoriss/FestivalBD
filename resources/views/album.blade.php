@extends('layouts.app')
@section('title', 'FESTIVAL BD-ALBUM')
@vite(['resources/css/album.css','resources/js/album.js'])
@section('content')
    <h1>FESTIVAL BD-ALBUM</h1>
    <p>Bienvenue sur la page des albums !</p>
    @php($messageErreur = $erreurDb ?? session('erreurDb'))

    @if ($messageErreur)
        <div style="padding: 10px 14px; margin: 12px 0; border: 1px solid #dc2626; background: #fee2e2; color: #991b1b; border-radius: 6px;">
            {{ $messageErreur }}
        </div>
    @endif
    @if ($albums->isEmpty())
        <p>Aucun album trouvé en base.</p>
    @else
        <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
            <thead>
            <tr style="background-color: #f2f2f2; text-align: left;">
                <th>
                    <div class="th-titre-filtre">
                        <input type="search" id="search-auteur" name="searchauteur" placeholder="Filtrer auteur...">
                        <span>Titre</span>
                    </div>
                </th>
                <th>date Parution</th>
                <th>Auteur</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($albums as $album)
                <tr>
                    <td>{{ $album->titre }}</td>
                    <td>{{ $album->date_parution }}</td>
                    <td>{{ $album->auteur?->prenom ?? '—' }}</td>                    <td class="col-action">
                        <button
                            type="button"
                            class="btn-supprimer"
                            data-id="{{ $album->id_albums }}"
                            title="Supprimer {{ $album->titre }}"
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
    <form method="post" action="{{ route('album') }}" class="form-ajout-album">
        @csrf
        <label><input name="titrealbum" type="text">titre album</label>
        <label><input name="dateparu" type="date">date parution</label>
        <label><input name="auteur" type="text">auteur</label>
        <input type="submit" name="addalbum">
    </form>
@endsection
