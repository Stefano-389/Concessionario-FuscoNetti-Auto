<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    // ELENCO AUTOMOBILI
    public function index()
    {
        $cars = Car::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('admin.cars.index', compact('cars'));
    }

    // FORM NUOVA AUTOMOBILE
    public function create()
    {
        $options = Option::orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('admin.cars.create', compact('options'));
    }

    // SALVATAGGIO AUTOMOBILE
    public function store(Request $request)
    {
        $data = $request->validate([

            // DATI PRINCIPALI
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'version' => 'nullable|string|max:255',
            'vehicle_condition' => 'required|in:Nuovo,Usato,Km 0',
            'registration_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'km' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0|max:9999999.99',

            // CARATTERISTICHE TECNICHE
            'fuel' => 'required|string|max:50',
            'transmission' => 'required|string|max:50',
            'body_type' => 'nullable|string|max:100',
            'engine_capacity' => 'nullable|integer|min:0',
            'power_kw' => 'nullable|integer|min:1',
            'euro_class' => 'nullable|string|max:50',
            'drive_type' => 'nullable|string|max:50',
            'doors' => 'nullable|integer|min:1',
            'seats' => 'nullable|integer|min:1',
            'color' => 'required|string|max:100',
            'owners' => 'nullable|integer|min:0',
            'warranty_months' => 'nullable|integer|min:0',

            // DESCRIZIONI
            'description' => 'required|string|max:10000',
            'offer_notes' => 'nullable|string|max:5000',

            // DISPONIBILITÀ
            'available' => 'required|boolean',

            // OPTIONAL
            'options' => 'nullable|array',
            'options.*' => 'integer|distinct|exists:options,id',

        ]);

        // RECUPERO OPTIONAL SELEZIONATI
        $selectedOptions = $data['options'] ?? [];

        unset($data['options']);

        // CALCOLO AUTOMATICO ANNO
        $data['year'] = (int) substr($data['registration_date'], 0, 4);

        // SALVATAGGIO NEL DATABASE
        DB::transaction(function () use ($data, $selectedOptions) {

            $car = Car::create($data);

            $car->options()->sync($selectedOptions);

        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Automobile inserita correttamente!');
    }

    // VISUALIZZAZIONE AUTOMOBILE
    public function show(string $id)
    {
        //
    }

    // FORM MODIFICA AUTOMOBILE
    public function edit(string $id)
    {
        //
    }

    // AGGIORNAMENTO AUTOMOBILE
    public function update(Request $request, string $id)
    {
        //
    }

    // ELIMINAZIONE AUTOMOBILE
    public function destroy(string $id)
    {
        //
    }
}