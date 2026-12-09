<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();

        // RICERCA DALLA NAVBAR
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('brand', 'like', '%' . $search . '%')
                    ->orWhere('model', 'like', '%' . $search . '%');

            });
        }

        // FILTRO CONDIZIONE DEL VEICOLO
        $selectedConditions = $request->array('condition');

        if (!empty($selectedConditions)) {
            $query->whereIn('vehicle_condition', $selectedConditions);
        }

        // FILTRO MARCHE
        $selectedBrands = $request->array('brand');

        if (!empty($selectedBrands)) {
            $query->whereIn('brand', $selectedBrands);
        }

        // FILTRO ALIMENTAZIONI
        $selectedFuels = $request->array('fuel');

        if (!empty($selectedFuels)) {
            $query->whereIn('fuel', $selectedFuels);
        }

        // ELENCO CONDIZIONI
        $conditions = ['Nuovo', 'Usato', 'Km 0'];

        // ELENCO MARCHE DAL DATABASE
        $brands = Car::select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        // ELENCO ALIMENTAZIONI DAL DATABASE
        $fuels = Car::select('fuel')
            ->distinct()
            ->orderBy('fuel')
            ->pluck('fuel');

        // RISULTATI DELLA RICERCA
        $cars = $query->get();

        return view('cars.index', compact(
            'cars',
            'brands',
            'fuels',
            'conditions',
            'selectedBrands',
            'selectedFuels',
            'selectedConditions'
        ));
    }

    // SCHEDA DETTAGLIO AUTOMOBILE
    public function show($id)
    {
        $car = Car::findOrFail($id);

        return view('cars.show', compact('car'));
    }
}