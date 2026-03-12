@extends('layouts.app')

@section('content')
    <h2>Ajouter un Étudiant</h2>
    <form action="{{ route('etudiants.store') }}" method="POST">
        @csrf
        <div>
            <label>Nom :</label><br>
            <input type="text" name="nom" value="{{ old('nom') }}" required>
            @error('nom') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <div>
            <label>Prénom :</label><br>
            <input type="text" name="prenom" value="{{ old('prenom') }}" required>
            @error('prenom') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <div>
            <label>CIN :</label><br>
            <input type="text" name="cin" value="{{ old('cin') }}" required>
            @error('cin') <span style="color:red">{{ $message }}</span> @enderror
        </div>
        <br>
        <button type="submit">Enregistrer</button>
        <a href="{{ route('etudiants.index') }}">Annuler</a>
    </form>
@endsection
