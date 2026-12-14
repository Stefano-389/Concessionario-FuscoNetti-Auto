<x-admin-layout>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>

            <h1 class="fw-bold">Gestione automobili</h1>

            <p class="text-secondary mb-0">
                {{ $cars->count() }} automobili in archivio
            </p>

        </div>

        <a href="{{ route('admin.cars.create') }}" class="btn btn-dark">

            <i class="fa-solid fa-plus me-2"></i>
            Nuova automobile

        </a>

    </div>

    {{-- MESSAGGIO DI CONFERMA --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            <i class="fa-solid fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi">
            </button>

        </div>
    @endif

    {{-- ORDINAMENTO AUTOMOBILI --}}
    <form method="GET" action="{{ route('admin.cars.index') }}"
        class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <label for="cars-sort" class="form-label fw-semibold mb-0">
            <i class="fa-solid fa-arrow-down-wide-short me-1" aria-hidden="true"></i> Ordina per
        </label>
        <select id="cars-sort" name="sort" class="form-select w-auto" style="max-width: 100%;"
            onchange="this.form.submit()">
            <option value="recent" @selected($sort === 'recent')>Ultima modifica</option>
            <option value="alphabetical" @selected($sort === 'alphabetical')>Marca e modello (A-Z)</option>
        </select>
        <noscript><button type="submit" class="btn btn-outline-dark">Applica</button></noscript>
    </form>

    <div class="card shadow-sm p-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">

                    <tr>
                        <th>Foto</th>
                        <th>Marca e modello</th>
                        <th>Anno</th>
                        <th>Chilometraggio</th>
                        <th>Alimentazione</th>
                        <th>Prezzo</th>
                        <th>Pubblicazione</th>
                        <th>Azioni</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($cars as $car)
                        <tr>

                            <td>
                                @if ($car->img)
                                    <img src="{{ route('cars.photo', [$car->id, 'cover']) }}" width="100" class="rounded car-cover"
                                        style="width: 100px;" alt="{{ $car->brand }} {{ $car->model }}">
                                @else
                                    <i class="fa-solid fa-car fa-2x text-secondary"></i>
                                @endif
                            </td>

                            <td>
                                <strong>
                                    {{ $car->brand }} {{ $car->model }}
                                </strong>

                                <br>

                                <small class="text-secondary">
                                    {{ $car->version }}
                                </small>
                            </td>

                            <td>{{ $car->year }}</td>

                            <td>
                                {{ number_format($car->km, 0, ',', '.') }} km
                            </td>

                            <td>{{ $car->fuel }}</td>

                            <td>
                                {{ number_format($car->price, 0, ',', '.') }} €
                            </td>

                            <td>

                                @if ($car->available)
                                    <span class="badge bg-success">
                                        Pubblicata
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        In bozza
                                    </span>
                                @endif

                            </td>

                            <td>

                                {{-- ANTEPRIMA PRIVATA AUTOMOBILE --}}
                                <a href="{{ route('admin.cars.preview', $car->id) }}"
                                    class="btn btn-sm btn-outline-dark"
                                    target="_blank" rel="noopener"
                                    title="Anteprima automobile" aria-label="Anteprima automobile">

                                    <i class="fa-solid fa-eye" aria-hidden="true"></i>

                                </a>

                                {{-- MODIFICA AUTOMOBILE --}}
                                <a href="{{ route('admin.cars.edit', $car->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Modifica automobile"
                                    aria-label="Modifica automobile">

                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>

                                </a>

                                {{-- GESTIONE FOTOGRAFIE --}}
                                <a href="{{ route('admin.cars.photos', $car->id) }}"
                                    class="btn btn-sm btn-outline-success"
                                    title="Gestione fotografie" aria-label="Gestione fotografie">

                                    <i class="fa-solid fa-images" aria-hidden="true"></i>

                                </a>

                                {{-- ELIMINAZIONE AUTOMOBILE --}}
                                <form action="{{ route('admin.cars.destroy', $car->id) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return window.confirm('Vuoi eliminare definitivamente questa automobile? Questa operazione non può essere annullata.');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        title="Elimina automobile" aria-label="Elimina automobile">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Nessuna automobile presente.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-admin-layout>