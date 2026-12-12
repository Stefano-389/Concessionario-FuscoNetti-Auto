<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OptionController extends Controller
{
    // ELENCO, RICERCA E FILTRO PER CATEGORIA
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:150',
            'category' => 'nullable|string|max:100',
        ]);

        $search = trim($filters['search'] ?? '');
        $category = $filters['category'] ?? '';
        $categories = $this->categories();
        $totalOptions = Option::count();

        $options = Option::withCount('cars')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $filteredCount = $options->count();
        $groupedOptions = $options->groupBy('category');

        return view('admin.options.index', compact(
            'categories', 'totalOptions', 'search', 'category', 'filteredCount', 'groupedOptions'
        ));
    }

    // INSERIMENTO
    public function store(Request $request)
    {
        Option::create($this->validateOption($request));

        return redirect()->route('admin.options.index')
            ->with('success', 'Optional aggiunto correttamente.');
    }

    // FORM MODIFICA
    public function edit(string $id)
    {
        $option = Option::withCount('cars')->findOrFail($id);
        $categories = $this->categories();

        return view('admin.options.edit', compact('option', 'categories'));
    }

    // AGGIORNAMENTO
    public function update(Request $request, string $id)
    {
        $option = Option::findOrFail($id);
        $option->update($this->validateOption($request, $option));

        return redirect()->route('admin.options.index')
            ->with('success', 'Optional modificato correttamente.');
    }

    // ELIMINAZIONE SOLO SE NON UTILIZZATO
    public function destroy(string $id)
    {
        $deleted = DB::transaction(function () use ($id) {
            $option = Option::lockForUpdate()->findOrFail($id);

            if ($option->cars()->exists()) {
                return false;
            }

            $option->delete();
            return true;
        });

        if (!$deleted) {
            return redirect()->route('admin.options.index')
                ->with('error', 'Non puoi eliminare un optional associato a una o più automobili.');
        }

        return redirect()->route('admin.options.index')
            ->with('success', 'Optional eliminato correttamente.');
    }

    private function categories()
    {
        return Option::select('category')->distinct()->orderBy('category')->pluck('category');
    }

    private function validateOption(Request $request, ?Option $option = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
        ], [
            'name.required' => 'Inserisci il nome dell’optional.',
            'name.max' => 'Il nome può contenere al massimo 100 caratteri.',
            'category.required' => 'Inserisci o seleziona una categoria.',
            'category.max' => 'La categoria può contenere al massimo 100 caratteri.',
        ]);

        $data['name'] = trim($data['name']);
        $data['category'] = trim($data['category']);

        // Riutilizza la grafia delle categorie esistenti, inclusa In evidenza.
        foreach ($this->categories()->push('In evidenza') as $existingCategory) {
            if (mb_strtolower($existingCategory) === mb_strtolower($data['category'])) {
                $data['category'] = $existingCategory;
                break;
            }
        }

        // Evita duplicati anche quando cambia solo il maiuscolo/minuscolo.
        $duplicates = Option::where('category', $data['category'])->get(['id', 'name']);
        foreach ($duplicates as $existing) {
            if (($option === null || $existing->id != $option->id)
                && mb_strtolower($existing->name) === mb_strtolower($data['name'])) {
                throw ValidationException::withMessages([
                    'name' => 'Questo optional esiste già nella categoria selezionata.',
                ]);
            }
        }

        return $data;
    }
}