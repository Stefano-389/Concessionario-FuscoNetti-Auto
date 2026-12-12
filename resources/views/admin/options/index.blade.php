<x-admin-layout>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Optional e accessori</h1>
            <p class="text-secondary mb-0">{{ $totalOptions }} optional nel catalogo del gestionale.</p>
        </div>
        <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark">
            <i class="fa-solid fa-car me-2"></i>Gestione automobili
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- AGGIUNTA RAPIDA --}}
    <div class="card shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3"><i class="fa-solid fa-plus me-2"></i>Nuovo optional</h4>
        <form method="POST" action="{{ route('admin.options.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-lg-5">
                <label for="optionName" class="form-label">Nome optional *</label>
                <input id="optionName" name="name" type="text" class="form-control" maxlength="100"
                    value="{{ old('name') }}" placeholder="Es. Sedili riscaldati" required>
            </div>
            <div class="col-12 col-lg-5">
                <label for="optionCategory" class="form-label">Categoria *</label>
                <input id="optionCategory" name="category" type="text" class="form-control" maxlength="100"
                    list="optionCategories" value="{{ old('category') }}" placeholder="Scegli o scrivi una categoria" required>
                <datalist id="optionCategories">
                    @foreach ($categories as $item)
                        <option value="{{ $item }}"></option>
                    @endforeach
                    @if (!$categories->contains('In evidenza'))
                        <option value="In evidenza"></option>
                    @endif
                </datalist>
            </div>
            <div class="col-12 col-lg-2">
                <button type="submit" class="btn btn-dark w-100">
                    <i class="fa-solid fa-plus me-1"></i>Aggiungi
                </button>
            </div>
            <div class="col-12">
                <small class="text-secondary">Per creare una categoria, scrivi un nuovo nome. Usa “In evidenza” per le voci della Storia del veicolo.</small>
            </div>
        </form>
    </div>

    {{-- RICERCA E FILTRI --}}
    <div class="card shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3"><i class="fa-solid fa-magnifying-glass me-2"></i>Cerca optional</h4>
        <form method="GET" action="{{ route('admin.options.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-lg-5">
                <label for="searchOption" class="form-label">Nome</label>
                <input id="searchOption" name="search" type="search" class="form-control" value="{{ $search }}"
                    maxlength="150" placeholder="Es. Bluetooth">
            </div>
            <div class="col-12 col-lg-4">
                <label for="filterCategory" class="form-label">Categoria</label>
                <select id="filterCategory" name="category" class="form-select">
                    <option value="">Tutte le categorie</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" @selected($category === $item)>
                            {{ $item === 'In evidenza' ? 'Storia del veicolo' : $item }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3 d-flex gap-2">
                <button class="btn btn-dark flex-grow-1" type="submit">Cerca</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.options.index') }}">Azzera</a>
            </div>
        </form>
    </div>

    {{-- ELENCO PER CATEGORIA --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h4 class="fw-bold mb-0">Elenco optional</h4>
        <span class="text-secondary">{{ $filteredCount }} risultati</span>
    </div>
    <p class="small text-secondary">Le modifiche valgono per tutte le vetture associate. Gli optional già utilizzati non possono essere eliminati.</p>

    <div class="accordion shadow-sm mb-4" id="adminOptionsAccordion">
        @forelse ($groupedOptions as $groupCategory => $items)
            @php
                $expanded = $search !== '' || $category !== '' || $loop->first;
                $panel = 'optionGroup' . $loop->index;
            @endphp
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button {{ $expanded ? '' : 'collapsed' }}" type="button"
                        data-bs-toggle="collapse" data-bs-target="#{{ $panel }}"
                        aria-expanded="{{ $expanded ? 'true' : 'false' }}" aria-controls="{{ $panel }}">
                        <span class="fw-semibold">{{ $groupCategory === 'In evidenza' ? 'Storia del veicolo' : $groupCategory }}</span>
                        <span class="badge bg-secondary ms-3">{{ $items->count() }}</span>
                    </button>
                </h2>
                <div id="{{ $panel }}" class="accordion-collapse collapse {{ $expanded ? 'show' : '' }}">
                    <div class="accordion-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Optional</th>
                                        <th class="text-center">Vetture associate</th>
                                        <th class="text-end pe-3">Azioni</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $option)
                                        <tr>
                                            <td class="ps-3">{{ $option->name }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ $option->cars_count > 0 ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $option->cars_count }}
                                                </span>
                                            </td>
                                            <td class="pe-3">
                                                <div class="d-flex gap-2 justify-content-end">
                                                    <a href="{{ route('admin.options.edit', $option->id) }}"
                                                        class="btn btn-sm btn-outline-dark" title="Modifica" aria-label="Modifica {{ $option->name }}">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                    @if ($option->cars_count === 0)
                                                        <form method="POST" action="{{ route('admin.options.destroy', $option->id) }}"
                                                            onsubmit="return confirm('Vuoi eliminare questo optional?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Elimina" aria-label="Elimina {{ $option->name }}">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                            aria-label="Eliminazione bloccata: optional in uso" title="Optional in uso">
                                                            <i class="fa-solid fa-lock"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-4 text-secondary">Nessun optional trovato. Prova a modificare i filtri.</div>
        @endforelse
    </div>
</x-admin-layout>