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
                        <th>Stato</th>
                        <th>Azioni</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($cars as $car)
                        <tr>

                            <td>
                                @if ($car->img)
                                    <img src="{{ asset($car->img) }}" width="100" class="rounded car-cover"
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
                                        Disponibile
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Non disponibile
                                    </span>
                                @endif

                            </td>

                            <td>

                                <a href="{{ route('cars.show', $car->id) }}" class="btn btn-sm btn-outline-dark"
                                    target="_blank" rel="noopener" title="Visualizza automobile">

                                    <i class="fa-solid fa-eye"></i>

                                </a>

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
