<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Titre modifiable par page, avec "FESTIVAL BD" par défaut -->
    <title>@yield('title', 'FESTIVAL BD')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- Inclusion du menu de navigation horizontal -->
@include('layouts.navigation')

<!-- Contenu principal de la page -->
<main class="container">
    @yield('content')
</main>

</body>
</html>
