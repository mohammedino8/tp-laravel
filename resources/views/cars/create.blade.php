@extends('layouts.app')

@section('content')
    <h2>Ajouter une Voiture</h2>
    <form action="{{ route('cars.store') }}" method="POST">
        @csrf
        <div>
            <label>Marque :</label><br>
            <input type="text" name="marque" value="{{ old('marque') }}" required>
        </div>
        <div>
            <label>Modèle :</label><br>
            <input type="text" name="model" value="{{ old('model') }}" required>
        </div>
        <div>
            <label>Type :</label><br>
            <input type="text" name="type" value="{{ old('type') }}" required>
        </div>
        <div>
            <label>Couleur :</label><br>
            <input type="text" name="color" value="{{ old('color') }}" required>
        </div>
        <div>
            <label>Propriétaire :</label><br>
            <select name="idETUDIANT" required>
                <option value="">-- Choisir --</option>
                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->idetudiant }}" {{ old('idETUDIANT') == $etudiant->idetudiant ? 'selected' : '' }}>
                        {{ $etudiant->nom }} {{ $etudiant->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>
        <button type="submit">Enregistrer</button>
        <a href="{{ route('cars.index') }}">Annuler</a>
    </form>
@endsection
