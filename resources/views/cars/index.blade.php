<x-layout>

    <div class="container py-5">

        {{-- TITOLO --}}
        <div class="text-center mb-5">

            <h1 class="fw-bold">Le nostre automobili</h1>

            <p class="text-secondary">
                Trova la vettura giusta per te.
            </p>

        </div>

        <div class="row g-4">

            {{-- MENU FILTRI --}}
            <aside class="col-12 col-lg-3">

                <div class="card shadow-sm p-3">

                    <h4 class="fw-bold">
                        <i class="fa-solid fa-sliders me-2"></i>
                        Filtri
                    </h4>

                    <hr>

                    <form method="GET" action="{{ route('cars.index') }}">

                        {{-- MANTIENE LA RICERCA --}}
                        @if (request()->filled('search'))

                            <input type="hidden" name="search"
                                value="{{ request('search') }}">

                        @endif

                        {{-- FILTRO CONDIZIONE --}}
                        <h5 class="fw-semibold">Condizione</h5>

                        @foreach ($conditions as $condition)

                            <label class="form-check mb-2">

                                <input type="checkbox"
                                    name="condition[]"
                                    value="{{ $condition }}"
                                    class="form-check-input"
                                    @checked(in_array($condition, $selectedConditions))>

                                {{ $condition }}

                            </label>

                        @endforeach

                        <hr>

                        {{-- FILTRO MARCA --}}
                        <h5 class="fw-semibold">Marca</h5>

                        @foreach ($brands as $brand)

                            <label class="form-check mb-2">

                                <input type="checkbox"
                                    name="brand[]"
                                    value="{{ $brand }}"
                                    class="form-check-input"
                                    @checked(in_array($brand, $selectedBrands))>

                                {{ $brand }}

                            </label>

                        @endforeach

                        <hr>

                        {{-- FILTRO ALIMENTAZIONE --}}
                        <h5 class="fw-semibold">Alimentazione</h5>

                        @foreach ($fuels as $fuel)

                            <label class="form-check mb-2">

                                <input type="checkbox"
                                    name="fuel[]"
                                    value="{{ $fuel }}"
                                    class="form-check-input"
                                    @checked(in_array($fuel, $selectedFuels))>

                                {{ $fuel }}

                            </label>

                        @endforeach

                        <hr>

                        {{-- PULSANTI FILTRI --}}
                        <button type="submit"
                            class="btn btn-dark w-100 mb-2">

                            Applica filtri

                        </button>

                        <a href="{{ route('cars.index') }}"
                            class="btn btn-outline-secondary w-100">

                            Azzera filtri

                        </a>

                    </form>

                </div>

            </aside>

            {{-- CATALOGO AUTOMOBILI --}}
            <section class="col-12 col-lg-9">

                <p class="fw-semibold">
                    {{ $cars->count() }} automobili trovate
                </p>

                <div class="row g-4">

                    @forelse ($cars as $car)

                        <div class="col-12 col-md-6">

                            <div class="card h-100 shadow-sm overflow-hidden">

                                {{-- FOTOGRAFIA --}}
                                @if ($car->img)

                                    <img src="{{ route('cars.photo', [$car->id, 'cover']) }}"
                                        class="card-img-top car-cover"
                                        alt="{{ $car->brand }} {{ $car->model }}"
                                        loading="lazy">

                                @else

                                    <div class="bg-light text-center py-5">

                                        <i class="fa-solid fa-car fa-4x text-secondary"></i>

                                    </div>

                                @endif

                                <div class="card-body d-flex flex-column">

                                    {{-- CONDIZIONE DEL VEICOLO --}}
                                    <div class="mb-2">

                                        <span class="badge
                                            {{ $car->vehicle_condition === 'Nuovo'
                                                ? 'bg-success'
                                                : ($car->vehicle_condition === 'Km 0'
                                                    ? 'bg-primary'
                                                    : 'bg-secondary') }}">

                                            {{ $car->vehicle_condition }}

                                        </span>

                                    </div>

                                    {{-- MARCA E MODELLO --}}
                                    <h4 class="fw-bold">

                                        {{ $car->brand }} {{ $car->model }}

                                    </h4>

                                    <p class="text-secondary">

                                        {{ $car->version }}

                                    </p>

                                    <hr>

                                    {{-- CARATTERISTICHE --}}
                                    <div class="row g-3">

                                        <div class="col-6">

                                            <i class="fa-solid fa-gas-pump me-1"></i>
                                            {{ $car->fuel }}

                                        </div>

                                        <div class="col-6">

                                            <i class="fa-solid fa-gauge me-1"></i>
                                            {{ number_format($car->km, 0, ',', '.') }} km

                                        </div>

                                        <div class="col-6">

                                            <i class="fa-solid fa-calendar me-1"></i>
                                            {{ $car->year }}

                                        </div>

                                        <div class="col-6">

                                            <i class="fa-solid fa-gear me-1"></i>
                                            {{ $car->transmission }}

                                        </div>

                                    </div>

                                    <hr>

                                    {{-- PREZZO E DETTAGLIO --}}
                                    <div class="mt-auto">

                                        <h3 class="fw-bold">

                                            {{ number_format($car->price, 0, ',', '.') }} €

                                        </h3>

                                        <a href="{{ route('cars.show', $car->id) }}"
                                            class="btn btn-dark w-100 mt-2">

                                            Scopri di più
                                            <i class="fa-solid fa-arrow-right ms-2"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="alert alert-secondary">

                                Nessuna automobile trovata.
                                Prova a modificare i filtri.

                            </div>

                        </div>

                    @endforelse

                </div>

            </section>

        </div>

    </div>

</x-layout>