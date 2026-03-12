<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scolarité - Simple</title>
</head>
<body>
    <header>
        <h1>Gestion Étudiants & Voitures</h1>
        <nav>
            <ul>
                <li><a href="{{ route('etudiants.index') }}">Étudiants</a></li>
                <li><a href="{{ route('cars.index') }}">Voitures</a></li>
            </ul>
        </nav>
        <hr>
    </header>

    <main>
        @if(session('success'))
            <p style="color: green;"><strong>{{ session('success') }}</strong></p>
        @endif

        @yield('content')
    </main>
</body>
</html>
