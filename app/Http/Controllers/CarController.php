<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('etudiant')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $etudiants = Etudiant::all();
        return view('cars.create', compact('etudiants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'marque' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'idETUDIANT' => 'required|exists:etudiants,idetudiant',
        ]);

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Voiture ajoutée!');
    }

    public function show($id)
    {
        $car = Car::with('etudiant')->findOrFail($id);
        return view('cars.show', compact('car'));
    }

    public function edit($id)
    {
        $car = Car::findOrFail($id);
        $etudiants = Etudiant::all();
        return view('cars.edit', compact('car', 'etudiants'));
    }

    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $validated = $request->validate([
            'marque' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'idETUDIANT' => 'required|exists:etudiants,idetudiant',
        ]);

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Voiture mise à jour!');
    }

    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Voiture supprimée!');
    }
}
