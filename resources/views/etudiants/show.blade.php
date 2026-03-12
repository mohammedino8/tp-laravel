@extends('layouts.app')

@section('content')
    <h2>Détails de l'Étudiant</h2>
    <p><strong>Nom :</strong> {{ $etudiant->nom }}</p>
    <p><strong>Prénom :</strong> {{ $etudiant->prenom }}</p>
    <p><strong>CIN :</strong> {{ $etudiant->cin }}</p>

    <hr>
    <h3>Voitures de cet étudiant</h3>
    @if($etudiant->cars->count() > 0)
        <table border="1">
            <thead>
                <tr>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Type</th>
                    <th>Couleur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($etudiant->cars as $car)
                <tr>
                    <td>{{ $car->marque }}</td>
                    <td>{{ $car->model }}</td>
                    <td>{{ $car->type }}</td>
                    <td>{{ $car->color }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucune voiture enregistrée.</p>
    @endif
    <br>
    <a href="{{ route('etudiants.index') }}">Retour</a>
@endsection
