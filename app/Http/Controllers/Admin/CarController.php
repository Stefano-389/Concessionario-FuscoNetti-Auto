<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CarController extends Controller
{
    // ELENCO AUTOMOBILI
    public function index(Request $request)
    {
        // Ordinamento predefinito: ultima modifica, incluse le nuove vetture.
        $sort = $request->query('sort') === 'alphabetical' ? 'alphabetical' : 'recent';

        $query = Car::query();

        if ($sort === 'alphabetical') {
            $query->orderBy('brand')->orderBy('model')->orderBy('id');
        } else {
            $query->orderByDesc('updated_at')->orderByDesc('id');
        }

        $cars = $query->get();

        return view('admin.cars.index', compact('cars', 'sort'));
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
        $data = $this->validateCar($request);

        $selectedOptions = $data['options'] ?? [];

        unset($data['options'], $data['options_present']);

        $data['year'] = (int) substr($data['registration_date'], 0, 4);

        $car = DB::transaction(function () use ($data, $selectedOptions) {

            $car = Car::create($data);

            $car->options()->sync($selectedOptions);

            return $car;
        });

        return redirect()
            ->route('admin.cars.photos', $car->id)
            ->with('success', 'Automobile inserita correttamente! Ora puoi aggiungere le fotografie.');
    }

    // ANTEPRIMA PRIVATA AUTOMOBILE
    public function show(string $id)
    {
        $car = Car::with(['images', 'options'])->findOrFail($id);

        return response()
            ->view('cars.show', compact('car'))
            ->header('Cache-Control', 'private, no-store');
    }

    // FORM MODIFICA AUTOMOBILE
    public function edit(string $id)
    {
        $car = Car::with('options')->findOrFail($id);

        $options = Option::orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('admin.cars.edit', compact('car', 'options'));
    }

    // AGGIORNAMENTO AUTOMOBILE
    public function update(Request $request, string $id)
    {
        $car = Car::findOrFail($id);

        $data = $this->validateCar($request, true);

        $selectedOptions = $data['options'] ?? [];

        unset($data['options'], $data['options_present']);

        if (!empty($data['registration_date'])) {

            $data['year'] = (int) substr($data['registration_date'], 0, 4);
        } else {

            unset($data['registration_date']);
        }

        DB::transaction(function () use ($car, $data, $selectedOptions) {

            $car->update($data);

            $car->options()->sync($selectedOptions);

            // Registra anche un salvataggio dei soli optional.
            $car->touch();
        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Automobile modificata correttamente!');
    }

    // ELIMINAZIONE AUTOMOBILE
    public function destroy(string $id)
    {
        $car = Car::findOrFail($id);

        DB::transaction(function () use ($car) {

            // RIMOZIONE ASSOCIAZIONI OPTIONAL
            $car->options()->detach();

            // RIMOZIONE RIFERIMENTI FOTOGRAFIE
            $car->images()->delete();

            // ELIMINAZIONE AUTOMOBILE
            $car->delete();
        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Automobile eliminata correttamente!');
    }

    // VALIDAZIONE CONDIVISA
    private function validateCar(Request $request, bool $editing = false)
    {
        $data = $request->validate([

            // DATI PRINCIPALI
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'version' => 'nullable|string|max:255',
            'vehicle_condition' => 'required|in:Nuovo,Usato,Km 0',

            'registration_date' => ($editing ? 'nullable' : 'required')
                . '|date_format:Y-m-d|before_or_equal:today',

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
            'options_present' => $editing ? 'required|in:1' : 'nullable|in:1',
            'options' => 'nullable|array',
            'options.*' => 'integer|distinct|exists:options,id',

            // VALUTAZIONE DEL PREZZO
            'price_rating_visible' => 'required|boolean',
            'price_rating_ranges' => 'nullable|array|size:6',
            'price_rating_ranges.*' => 'nullable|integer|min:1|max:9999999',

        ]);

        // RECUPERO FASCE DI PREZZO
        $ranges = array_values($data['price_rating_ranges'] ?? []);

        $ranges = array_map(function ($value) {

            return $value === null || $value === ''
                ? null
                : (int) $value;
        }, $ranges);

        // CONTROLLO VISIBILITÀ
        $data['price_rating_visible'] = $request->boolean('price_rating_visible');

        if ($data['price_rating_visible']) {

            if (count($ranges) !== 6 || in_array(null, $ranges, true)) {

                throw ValidationException::withMessages([
                    'price_rating_ranges' => 'Inserisci tutti e sei i valori della valutazione del prezzo.',
                ]);
            }

            // CONTROLLO ORDINE CRESCENTE
            for ($i = 1; $i < count($ranges); $i++) {

                if ($ranges[$i] <= $ranges[$i - 1]) {

                    throw ValidationException::withMessages([
                        'price_rating_ranges' => 'Le fasce di prezzo devono essere inserite in ordine crescente.',
                    ]);
                }
            }
        }

        // SALVATAGGIO FASCE
        $data['price_rating_ranges'] =
            count(array_filter($ranges)) > 0 ? $ranges : null;

        return $data;
    }
}