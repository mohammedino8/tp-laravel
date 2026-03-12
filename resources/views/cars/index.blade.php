@extends('layouts.app')

@section('content')
    <h2>Liste des Voitures</h2>
    <p><a href="{{ route('cars.create') }}">Ajouter une Voiture</a></p>

    <table border="1">
        <thead>
            <tr>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Type</th>
                <th>Couleur</th>
                <th>Propriétaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cars as $car)
            <tr>
                <td>{{ $car->marque }}</td>
                <td>{{ $car->model }}</td>
                <td>{{ $car->type }}</td>
                <td>{{ $car->color }}</td>
                <td>
                    @if($car->etudiant)
                        {{ $car->etudiant->nom }} {{ $car->etudiant->prenom }}
                    @endif
                </td>
                <td>
                    <a href="{{ route('cars.show', $car->id) }}">Voir</a>
                    <a href="{{ route('cars.edit', $car->id) }}">Modifier</a>
                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
