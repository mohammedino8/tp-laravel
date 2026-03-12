@extends('layouts.app')

@section('content')
    <h2>Modifier la Voiture</h2>
    <form action="{{ route('cars.update', $car->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Marque :</label><br>
            <input type="text" name="marque" value="{{ old('marque', $car->marque) }}" required>
        </div>
        <div>
            <label>Modèle :</label><br>
            <input type="text" name="model" value="{{ old('model', $car->model) }}" required>
        </div>
        <div>
            <label>Type :</label><br>
            <input type="text" name="type" value="{{ old('type', $car->type) }}" required>
        </div>
        <div>
            <label>Couleur :</label><br>
            <input type="text" name="color" value="{{ old('color', $car->color) }}" required>
        </div>
        <div>
            <label>Propriétaire :</label><br>
            <select name="idETUDIANT" required>
                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->idetudiant }}" {{ old('idETUDIANT', $car->idETUDIANT) == $etudiant->idetudiant ? 'selected' : '' }}>
                        {{ $etudiant->nom }} {{ $etudiant->prenom }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>
        <button type="submit">Mettre à jour</button>
        <a href="{{ route('cars.index') }}">Annuler</a>
    </form>
@endsection
