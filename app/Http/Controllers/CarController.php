<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CarController extends Controller
{
    // ELENCO AUTOMOBILI PUBBLICATE
    public function index(Request $request)
    {
        // VALIDAZIONE DEI PARAMETRI DEL CATALOGO
        $validator = Validator::make($request->query(), [
            'search' => 'nullable|string|max:150',
            'condition' => 'sometimes|array|list|max:3',
            'condition.*' => 'required|string|in:Nuovo,Usato,Km 0',
            'brand' => 'sometimes|array|list|max:100',
            'brand.*' => 'required|string|max:255',
            'fuel' => 'sometimes|array|list|max:100',
            'fuel.*' => 'required|string|max:255',
        ]);

        abort_if($validator->fails(), 400, 'Parametri di ricerca non validi.');

        $filters = $validator->validated();
        $query = Car::where('available', true);

        // RICERCA
        if (filled($filters['search'] ?? null)) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search) {

                $q->where('brand', 'like', '%' . $search . '%')
                    ->orWhere('model', 'like', '%' . $search . '%');
            });
        }

        // FILTRO CONDIZIONE
        $selectedConditions = $filters['condition'] ?? [];

        if (!empty($selectedConditions)) {
            $query->whereIn('vehicle_condition', $selectedConditions);
        }

        // FILTRO MARCA
        $selectedBrands = $filters['brand'] ?? [];

        if (!empty($selectedBrands)) {
            $query->whereIn('brand', $selectedBrands);
        }

        // FILTRO ALIMENTAZIONE
        $selectedFuels = $filters['fuel'] ?? [];

        if (!empty($selectedFuels)) {
            $query->whereIn('fuel', $selectedFuels);
        }

        // VALORI DEI FILTRI
        $conditions = ['Nuovo', 'Usato', 'Km 0'];

        $brands = Car::where('available', true)
            ->select('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $fuels = Car::where('available', true)
            ->select('fuel')
            ->distinct()
            ->orderBy('fuel')
            ->pluck('fuel');

        // RECUPERO AUTOMOBILI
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

    // SCHEDA AUTOMOBILE PUBBLICATA
    public function show(string $id)
    {
        $car = Car::where('available', true)
            ->findOrFail($id);

        return view('cars.show', compact('car'));
    }

    // VISUALIZZAZIONE FOTOGRAFIE
    public function photo(Request $request, string $id, string $photo)
    {
        $car = Car::findOrFail($id);

        $user = $request->user();

        $isAdmin = $user instanceof User && $user->is_admin;

        abort_unless($car->available || $isAdmin, 404);

        $path = $photo === 'cover'
            ? $car->img
            : $car->images()->findOrFail($photo)->path;

        abort_if(empty($path), 404);

        $filename = basename($path);

        $headers = ['Cache-Control' => 'private, no-store'];

        // NUOVE FOTOGRAFIE NELLO STORAGE PRIVATO
        if ($path === 'car-photos/' . $car->id . '/' . $filename) {

            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('local');

            abort_unless($disk->exists($path), 404);

            return $disk->response($path, null, $headers);
        }

        // FOTOGRAFIE PRECEDENTI
        if ($path === 'media/cars/' . $car->id . '/' . $filename) {

            abort_unless(is_file(public_path($path)), 404);

            return response()->file(public_path($path), $headers);
        }

        abort(404);
    }
}