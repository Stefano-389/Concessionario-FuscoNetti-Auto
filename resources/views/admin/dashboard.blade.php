<x-admin-layout>

    {{-- INTESTAZIONE --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Dashboard</h1>
            <p class="text-secondary mb-0">Benvenuto, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-dark">
            <i class="fa-solid fa-plus me-2"></i>Nuova automobile
        </a>
    </div>

    {{-- STATISTICHE --}}
    @php
        $statistics = [
            ['label' => 'Automobili totali', 'value' => $totalCars, 'icon' => 'fa-car', 'color' => 'primary'],
            ['label' => 'Pubblicate', 'value' => $publishedCars, 'icon' => 'fa-globe', 'color' => 'success'],
            ['label' => 'In bozza', 'value' => $draftCars, 'icon' => 'fa-file-pen', 'color' => 'warning'],
            ['label' => 'Senza fotografie', 'value' => $carsWithoutPhotos, 'icon' => 'fa-images', 'color' => 'danger'],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($statistics as $statistic)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100 border-start border-4 border-{{ $statistic['color'] }}">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="text-secondary small">{{ $statistic['label'] }}</span>
                            <i class="fa-solid {{ $statistic['icon'] }} text-{{ $statistic['color'] }} fs-4" aria-hidden="true"></i>
                        </div>
                        <p class="fs-2 fw-bold mb-0">{{ $statistic['value'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- AZIONI RAPIDE --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3"><i class="fa-solid fa-bolt me-2"></i>Azioni rapide</h4>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <a href="{{ route('admin.cars.create') }}" class="btn btn-dark w-100 py-3">
                        <i class="fa-solid fa-plus me-2"></i>Nuova automobile
                    </a>
                </div>
                <div class="col-12 col-md-4">
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark w-100 py-3">
                        <i class="fa-solid fa-car me-2"></i>Gestione automobili
                    </a>
                </div>
                <div class="col-12 col-md-4">
                    <a href="{{ route('cars.index') }}" class="btn btn-outline-dark w-100 py-3" target="_blank" rel="noopener">
                        <i class="fa-solid fa-globe me-2"></i>Visualizza catalogo
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- VETTURE SENZA FOTOGRAFIE --}}
    @if ($carsWithoutPhotos > 0)
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-2"><i class="fa-solid fa-images text-danger me-2"></i>Fotografie da aggiungere</h4>
                <p class="text-secondary small">{{ $carsWithoutPhotos }} {{ $carsWithoutPhotos === 1 ? 'automobile senza fotografie' : 'automobili senza fotografie' }}.</p>
                @foreach ($missingPhotosCars as $car)
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-top py-2">
                        <span class="fw-semibold">{{ $car->brand }} {{ $car->model }}</span>
                        <a href="{{ route('admin.cars.photos', $car->id) }}" class="btn btn-sm btn-outline-dark">
                            <i class="fa-solid fa-camera me-1"></i>Aggiungi foto
                        </a>
                    </div>
                @endforeach
                @if ($carsWithoutPhotos > 5)
                    <a href="{{ route('admin.cars.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Vai a tutte le automobili</a>
                @endif
            </div>
        </div>
    @endif

    {{-- ULTIMI INSERIMENTI --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-3 p-sm-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h4 class="fw-bold mb-0"><i class="fa-solid fa-clock me-2"></i>Ultime automobili inserite</h4>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-sm btn-outline-dark">Vedi tutte</a>
            </div>
            {{-- TABELLA DESKTOP --}}
            <div class="table-responsive d-none d-xl-block">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Automobile</th>
                            <th scope="col">Prezzo</th>
                            <th scope="col">Stato</th>
                            <th scope="col" class="text-end">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentCars as $car)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($car->img)
                                            <img src="{{ route('cars.photo', [$car->id, 'cover']) }}"
                                                alt="" width="64" height="48" loading="lazy"
                                                class="rounded flex-shrink-0 object-fit-contain">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center flex-shrink-0" style="width: 64px; height: 48px;">
                                                <i class="fa-solid fa-car text-secondary" aria-hidden="true"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $car->brand }} {{ $car->model }}</div>
                                            <small class="text-secondary">{{ $car->version }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-nowrap">{{ number_format($car->price, 0, ',', '.') }} €</td>
                                <td>
                                    <span class="badge {{ $car->available ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $car->available ? 'Pubblicata' : 'In bozza' }}
                                    </span>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.cars.preview', $car->id) }}" class="btn btn-sm btn-outline-dark" title="Anteprima" aria-label="Anteprima">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-sm btn-outline-dark" title="Modifica" aria-label="Modifica">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Nessuna automobile inserita.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- SCHEDE SMARTPHONE E TABLET --}}
            <div class="d-xl-none">
                @forelse ($recentCars as $car)
                    <article class="border rounded p-3 mb-3">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            @if ($car->img)
                                <img src="{{ route('cars.photo', [$car->id, 'cover']) }}"
                                    alt="" width="80" height="60" loading="lazy"
                                    class="dashboard-car-thumb rounded">
                            @else
                                <div class="dashboard-car-thumb rounded d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-car text-secondary" aria-hidden="true"></i>
                                </div>
                            @endif
                            <div class="dashboard-car-text flex-grow-1">
                                <div class="fw-semibold">{{ $car->brand }} {{ $car->model }}</div>
                                <small class="text-secondary">{{ $car->version }}</small>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <span class="fw-bold">{{ number_format($car->price, 0, ',', '.') }} €</span>
                            <span class="badge {{ $car->available ? 'bg-success' : 'bg-secondary' }}">
                                {{ $car->available ? 'Pubblicata' : 'In bozza' }}
                            </span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.cars.preview', $car->id) }}"
                                class="btn btn-outline-dark flex-fill">
                                <i class="fa-solid fa-eye me-1" aria-hidden="true"></i>Anteprima
                            </a>
                            <a href="{{ route('admin.cars.edit', $car->id) }}"
                                class="btn btn-outline-dark flex-fill">
                                <i class="fa-solid fa-pen me-1" aria-hidden="true"></i>Modifica
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-center text-secondary py-3 mb-0">Nessuna automobile inserita.</p>
                @endforelse
            </div>
        </div>
    </div>

</x-admin-layout>