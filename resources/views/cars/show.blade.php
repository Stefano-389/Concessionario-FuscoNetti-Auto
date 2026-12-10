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

                            {{-- FOTO DI COPERTINA --}}
                            @if ($car->img)
                                <div class="carousel-item active">

                                    <button type="button" class="btn p-0 border-0 w-100 d-block" data-bs-toggle="modal"
                                        data-bs-target="#photoModal" aria-label="Ingrandisci fotografia">

                                        <img src="{{ route('cars.photo', [$car->id, 'cover']) }}" class="d-block w-100 car-cover"
                                            alt="{{ $car->brand }} {{ $car->model }}">

                                    </button>

                                </div>
                            @endif

                            {{-- FOTO AGGIUNTIVE --}}
                            @foreach ($car->images->sortBy('position') as $image)
                                <div class="carousel-item {{ !$car->img && $loop->first ? 'active' : '' }}">

                                    <button type="button" class="btn p-0 border-0 w-100 d-block" data-bs-toggle="modal"
                                        data-bs-target="#photoModal" aria-label="Ingrandisci fotografia">

                                        <img src="{{ route('cars.photo', [$car->id, $image->id]) }}" class="d-block w-100 car-cover"
                                            alt="{{ $car->brand }} {{ $car->model }}">

                                    </button>

                                </div>
                            @endforeach

                        </div>

                        {{-- FRECCE DEL CAROSELLO --}}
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

                                <img src="{{ route('cars.photo', [$car->id, 'cover']) }}" alt="Copertina">

                            </button>
                        @endif

                        {{-- MINIATURE FOTO AGGIUNTIVE --}}
                        @foreach ($car->images->sortBy('position') as $image)
                            <button type="button" class="gallery-thumb" data-bs-target="#carGallery"
                                data-bs-slide-to="{{ $loop->index + ($car->img ? 1 : 0) }}"
                                aria-label="Fotografia aggiuntiva {{ $loop->iteration }}">

                                <img src="{{ route('cars.photo', [$car->id, $image->id]) }}" alt="Fotografia vettura" loading="lazy">

                            </button>
                        @endforeach

                    </div>

                    {{-- CONTATORE FOTOGRAFIE --}}
                    <p class="text-center text-secondary mt-3">

                        <i class="fa-solid fa-images"></i>

                        {{ $car->images->count() + ($car->img ? 1 : 0) }}
                        fotografie disponibili

                    </p>
                @else
                    {{-- AUTOMOBILE SENZA FOTOGRAFIE --}}
                    <div class="card shadow-sm bg-light rounded d-flex
                        flex-column align-items-center justify-content-center"
                        style="aspect-ratio: 4 / 3;">

                        <i class="fa-solid fa-car fa-5x text-secondary mb-3"></i>

                        <p class="text-secondary mb-0">
                            Fotografie in arrivo
                        </p>

                    </div>

                @endif

            </div>

            {{-- INFORMAZIONI VETTURA --}}
            <div class="col-12 col-lg-5">

                <div class="card shadow-sm p-4">

                    {{-- MARCA E MODELLO --}}
                    <h1 class="fw-bold">
                        {{ $car->brand }} {{ $car->model }}
                    </h1>

                    {{-- VERSIONE --}}
                    <p class="text-secondary">
                        {{ $car->version }}
                    </p>

                    {{-- PREZZO --}}
                    <h2 class="fw-bold">
                        {{ number_format($car->price, 0, ',', '.') }} €
                    </h2>

                    <hr>

                    {{-- CARATTERISTICHE TECNICHE --}}
                    <h5 class="fw-bold mb-3">
                        Caratteristiche tecniche
                    </h5>

                    {{-- IMMATRICOLAZIONE --}}
                    <p>
                        <i class="fa-solid fa-calendar me-2"></i>
                        Immatricolazione:
                        {{ $car->registration_date ? $car->registration_date->format('m/Y') : $car->year }}
                    </p>

                    {{-- CHILOMETRAGGIO --}}
                    <p>
                        <i class="fa-solid fa-gauge me-2"></i>
                        Chilometraggio:
                        {{ number_format($car->km, 0, ',', '.') }} km
                    </p>

                    {{-- ALIMENTAZIONE --}}
                    <p>
                        <i class="fa-solid fa-gas-pump me-2"></i>
                        Alimentazione: {{ $car->fuel }}
                    </p>

                    {{-- CAMBIO --}}
                    <p>
                        <i class="fa-solid fa-gear me-2"></i>
                        Cambio: {{ $car->transmission }}
                    </p>

                    {{-- CILINDRATA --}}
                    @if ($car->engine_capacity)
                        <p>
                            <i class="fa-solid fa-gears me-2"></i>
                            Cilindrata:
                            {{ number_format($car->engine_capacity, 0, ',', '.') }} cm³
                        </p>
                    @endif

                    {{-- POTENZA --}}
                    @if ($car->power_kw)
                        <p>
                            <i class="fa-solid fa-bolt me-2"></i>
                            Potenza:
                            {{ $car->power_kw }} kW /
                            {{ round($car->power_kw * 1.35962) }} CV
                        </p>
                    @endif

                    {{-- CLASSE AMBIENTALE --}}
                    @if ($car->euro_class)
                        <p>
                            <i class="fa-solid fa-leaf me-2"></i>
                            Classe ambientale: {{ $car->euro_class }}
                        </p>
                    @endif

                    {{-- CARROZZERIA --}}
                    @if ($car->body_type)
                        <p>
                            <i class="fa-solid fa-car-side me-2"></i>
                            Carrozzeria: {{ $car->body_type }}
                        </p>
                    @endif

                    {{-- TRAZIONE --}}
                    @if ($car->drive_type)
                        <p>
                            <i class="fa-solid fa-road me-2"></i>
                            Trazione: {{ $car->drive_type }}
                        </p>
                    @endif

                    {{-- NUMERO PORTE --}}
                    @if ($car->doors)
                        <p>
                            <i class="fa-solid fa-door-open me-2"></i>
                            Porte: {{ $car->doors }}
                        </p>
                    @endif

                    {{-- NUMERO POSTI --}}
                    @if ($car->seats)
                        <p>
                            <i class="fa-solid fa-users me-2"></i>
                            Posti: {{ $car->seats }}
                        </p>
                    @endif

                    {{-- COLORE --}}
                    <p>
                        <i class="fa-solid fa-palette me-2"></i>
                        Colore: {{ $car->color }}
                    </p>

                    {{-- PRECEDENTI PROPRIETARI --}}
                    @if (!is_null($car->owners))
                        <p>
                            <i class="fa-solid fa-user me-2"></i>
                            Precedenti proprietari: {{ $car->owners }}
                        </p>
                    @endif

                    {{-- GARANZIA --}}
                    @if (!is_null($car->warranty_months))
                        <p>
                            <i class="fa-solid fa-shield-halved me-2"></i>
                            Garanzia: {{ $car->warranty_months }} mesi
                        </p>
                    @endif


                </div>

            </div>

        </div>


        {{-- STORIA E DESCRIZIONE DEL VEICOLO --}}
        @php
            $highlights = $car->options->where('category', 'In evidenza')->sortBy('name');
        @endphp

        @if ($highlights->isNotEmpty() || filled($car->offer_notes))

            <div class="card shadow-sm p-4 mt-4">

                @if ($highlights->isNotEmpty())

                    <h4 class="fw-bold mb-4">
                        Storia del veicolo
                    </h4>

                    <div class="row g-2">

                        @foreach ($highlights as $highlight)
                            <div class="col-12 col-md-6">

                                <i class="fa-solid fa-check text-success me-2"></i>

                                {{ $highlight->name }}

                            </div>
                        @endforeach

                    </div>

                @endif

                @if (filled($car->offer_notes))

                    @if ($highlights->isNotEmpty())
                        <hr>
                    @endif

                    <h4 class="fw-bold mb-3">
                        Descrizione del veicolo
                    </h4>

                    <p class="mb-0" style="white-space: pre-line;">{{ $car->offer_notes }}</p>

                @endif

            </div>

        @endif

        {{-- OPTIONAL E ACCESSORI --}}
        <x-car-options :car="$car" />

        {{-- METODI DI ACQUISTO --}}
        @if (filled($car->description))
            <div class="card shadow-sm p-4 mt-4">

                <h4 class="fw-bold mb-3">
                    Metodi di acquisto
                </h4>

                <p class="mb-0" style="white-space: pre-line;">{{ $car->description }}</p>

            </div>
        @endif

        {{-- VALUTAZIONE DEL PREZZO --}}
        <x-car-price-rating :car="$car" />

    </div>

    {{-- MODALE FOTOGRAFIA A SCHERMO INTERO --}}
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalTitle" aria-hidden="true">

        <div class="modal-dialog modal-fullscreen">

            <div class="modal-content bg-dark text-white">

                {{-- INTESTAZIONE MODALE --}}
                <div class="modal-header border-0">

                    <h5 class="modal-title" id="photoModalTitle">
                        {{ $car->brand }} {{ $car->model }}
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Chiudi">
                    </button>

                </div>

                {{-- FOTOGRAFIA INGRANDITA --}}
                <div
                    class="modal-body d-flex align-items-center
                    justify-content-center overflow-hidden">

                    <img id="fullscreenPhoto" class="w-100 h-100 object-fit-contain" alt="Fotografia ingrandita">

                    {{-- FRECCE MODALE --}}
                    @if ($car->images->count() + ($car->img ? 1 : 0) > 1)
                        <button type="button" id="prevPhoto"
                            class="btn btn-dark border border-secondary rounded-circle
                            position-absolute top-50 start-0 translate-middle-y ms-3"
                            aria-label="Fotografia precedente">

                            <i class="fa-solid fa-chevron-left"></i>

                        </button>

                        <button type="button" id="nextPhoto"
                            class="btn btn-dark border border-secondary rounded-circle
                            position-absolute top-50 end-0 translate-middle-y me-3"
                            aria-label="Fotografia successiva">

                            <i class="fa-solid fa-chevron-right"></i>

                        </button>
                    @endif

                </div>

            </div>

        </div>

    </div>

</x-layout>