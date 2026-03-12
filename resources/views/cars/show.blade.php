@extends('layouts.app')

@section('content')
    <h2>Détails de la Voiture</h2>
    <ul>
        <li><strong>Marque :</strong> {{ $car->marque }}</li>
        <li><strong>Modèle :</strong> {{ $car->model }}</li>
        <li><strong>Type :</strong> {{ $car->type }}</li>
        <li><strong>Couleur :</strong> {{ $car->color }}</li>
        <li><strong>Propriétaire :</strong> {{ $car->etudiant->nom }} {{ $car->etudiant->prenom }}</li>
    </ul>
    <br>
    <a href="{{ route('cars.index') }}">Retour</a>
@endsection
