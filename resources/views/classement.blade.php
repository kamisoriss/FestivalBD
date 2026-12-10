@extends('layouts.app')
@section('title', 'FESTIVAL BD - CLASSEMENT')

@section('content')
    <h1>CLASSEMENT DES AUTEURS POPULAIRES</h1>
    <p>Découvrez les auteurs les plus plébiscités selon les albums aimés par les visiteurs.</p>

    @php($messageErreur = $erreurDb ?? session('erreurDb'))

    @if ($messageErreur)
        <div class="alert-db">
            {{ $messageErreur }}
        </div>
    @endif

    <form method="GET" action="{{ route('classement') }}" class="filter-bar">
        <label for="n">Nombre d'auteurs affichés :</label>
        <select name="n" id="n" onchange="this.form.submit()">
            @foreach ([5, 10, 20] as $option)
                <option value="{{ $option }}" @selected(($limite ?? 5) === $option)>Top {{ $option }}</option>
            @endforeach
        </select>
    </form>

    @if ($auteurs->isEmpty())
        <p>Aucun auteur trouvé pour le moment.</p>
    @else
        <table class="table-classement">
            <thead>
            <tr>
                <th>Rang</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>J'aime</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($auteurs as $index => $auteur)
                <tr>
                    <td class="rang-badge">#{{ $index + 1 }}</td>
                    <td>{{ $auteur->nom ?? '—' }}</td>
                    <td>{{ $auteur->prenom ?? '—' }}</td>
                    <td class="nb-likes">{{ $auteur->nb_likes ?? 0 }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
