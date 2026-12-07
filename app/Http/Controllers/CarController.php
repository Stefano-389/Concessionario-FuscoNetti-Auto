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
            'selectedBrands',
            'selectedFuels'
        ));
    }

            public function show($id)
        {
            $car = Car::findOrFail($id);

            return view('cars.show', compact('car'));
        }
}