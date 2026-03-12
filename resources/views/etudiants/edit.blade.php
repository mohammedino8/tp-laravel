@extends('layouts.app')

@section('content')
    <h2>Modifier l'Étudiant</h2>
    <form action="{{ route('etudiants.update', $etudiant->idetudiant) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nom :</label><br>
            <input type="text" name="nom" value="{{ old('nom', $etudiant->nom) }}" required>
            @error('nom') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <div>
            <label>Prénom :</label><br>
            <input type="text" name="prenom" value="{{ old('prenom', $etudiant->prenom) }}" required>
            @error('prenom') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <div>
            <label>CIN :</label><br>
            <input type="text" name="cin" value="{{ old('cin', $etudiant->cin) }}" required>
            @error('cin') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <br>
        <button type="submit">Mettre à jour</button>
        <a href="{{ route('etudiants.index') }}">Annuler</a>
    </form>
@endsection
