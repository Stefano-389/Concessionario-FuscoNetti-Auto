<x-layout>

    <div class="container py-5">

        {{-- TORNA AL CATALOGO --}}
        <a href="{{ route('cars.index') }}" class="btn btn-outline-dark mb-4">

            <i class="fa-solid fa-arrow-left"></i>
            Torna alle automobili

        </a>

        <div class="row g-4">

            {{-- GALLERIA FOTOGRAFICA --}}
            <div class="col-12 col-lg-7">

                @if ($car->img || $car->images->isNotEmpty())

                    <div id="carGallery" class="carousel slide rounded overflow-hidden shadow-sm">

                        <div class="carousel-inner">

                            {{-- COPERTINA --}}
                            @if ($car->img)
                                <div class="carousel-item active">

                                    <img src="{{ asset($car->img) }}" class="d-block w-100 car-cover"
                                        alt="{{ $car->brand }} {{ $car->model }}">

                                </div>
                            @endif

                            {{-- FOTO AGGIUNTIVE --}}
                            @foreach ($car->images->sortBy('position') as $image)
                                <div class="carousel-item {{ !$car->img && $loop->first ? 'active' : '' }}">

                                    <img src="{{ asset($image->path) }}" class="d-block w-100 car-cover"
                                        alt="{{ $car->brand }} {{ $car->model }}">

                                </div>
                            @endforeach

                        </div>

                        {{-- FRECCE --}}
                        @if ($car->images->count() + ($car->img ? 1 : 0) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carGallery"
                                data-bs-slide="prev">

                                <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
                                <span class="visually-hidden">Precedente</span>

                            </button>

                            <button class="carousel-control-next" type="button" data-bs-target="#carGallery"
                                data-bs-slide="next">

                                <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
                                <span class="visually-hidden">Successiva</span>

                            </button>
                        @endif

                    </div>

                    {{-- MINIATURE FOTOGRAFICHE --}}
                    <div class="d-flex gap-2 mt-3 overflow-auto">

                        {{-- MINIATURA COPERTINA --}}
                        @if ($car->img)
                            <button type="button" class="gallery-thumb" data-bs-target="#carGallery"
                                data-bs-slide-to="0" aria-label="Foto di copertina">

                                <img src="{{ asset($car->img) }}" alt="Copertina">

                            </button>
                        @endif

                        {{-- MINIATURE FOTO AGGIUNTIVE --}}
                        @foreach ($car->images->sortBy('position') as $image)
                            <button type="button" class="gallery-thumb" data-bs-target="#carGallery"
                                data-bs-slide-to="{{ $loop->index + ($car->img ? 1 : 0) }}"
                                aria-label="Fotografia aggiuntiva {{ $loop->iteration }}">

                                <img src="{{ asset($image->path) }}" alt="Fotografia vettura" loading="lazy">

                            </button>
                        @endforeach

                    </div>

                    <p class="text-center text-secondary mt-3">

                        <i class="fa-solid fa-images"></i>

                        {{ $car->images->count() + ($car->img ? 1 : 0) }}
                        fotografie disponibili

                    </p>
                @else
                    <div class="card shadow-sm text-center py-5">
                        <i class="fa-solid fa-car fa-5x text-secondary"></i>
                    </div>

                @endif

            </div>

            {{-- INFORMAZIONI VETTURA --}}
            <div class="col-12 col-lg-5">

                <div class="card shadow-sm p-4">

                    <h1 class="fw-bold">
                        {{ $car->brand }} {{ $car->model }}
                    </h1>

                    <p class="text-secondary">
                        {{ $car->version }}
                    </p>

                    <h2 class="fw-bold">
                        {{ number_format($car->price, 0, ',', '.') }} €
                    </h2>

                    <hr>

                    <h5 class="fw-bold mb-3">
                        Caratteristiche tecniche
                    </h5>

                    <p>
                        <i class="fa-solid fa-calendar me-2"></i>
                        Anno: {{ $car->year }}
                    </p>

                    <p>
                        <i class="fa-solid fa-gauge me-2"></i>
                        Chilometraggio:
                        {{ number_format($car->km, 0, ',', '.') }} km
                    </p>

                    <p>
                        <i class="fa-solid fa-gas-pump me-2"></i>
                        Alimentazione: {{ $car->fuel }}
                    </p>

                    <p>
                        <i class="fa-solid fa-gear me-2"></i>
                        Cambio: {{ $car->transmission }}
                    </p>

                    <p>
                        <i class="fa-solid fa-palette me-2"></i>
                        Colore: {{ $car->color }}
                    </p>

                    <hr>

                    <h5 class="fw-bold">Descrizione</h5>

                    <p>{{ $car->description }}</p>

                </div>

            </div>

        </div>

    </div>

</x-layout>
