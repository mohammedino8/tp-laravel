@extends('layouts.app')

@section('content')
    <h2>Liste des Étudiants</h2>
    <p><a href="{{ route('etudiants.create') }}">Ajouter un Étudiant</a></p>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>CIN</th>
                <th>Voitures</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($etudiants as $etudiant)
            <tr>
                <td>{{ $etudiant->idetudiant }}</td>
                <td>{{ $etudiant->nom }}</td>
                <td>{{ $etudiant->prenom }}</td>
                <td>{{ $etudiant->cin }}</td>
                <td>{{ $etudiant->cars->count() }}</td>
                <td>
                    <a href="{{ route('etudiants.show', $etudiant->idetudiant) }}">Voir</a>
                    <a href="{{ route('etudiants.edit', $etudiant->idetudiant) }}">Modifier</a>
                    <form action="{{ route('etudiants.destroy', $etudiant->idetudiant) }}" method="POST">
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
