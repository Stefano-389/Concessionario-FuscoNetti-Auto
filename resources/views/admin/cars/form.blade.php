@php
    $editing = isset($car);

    $selectedOptions = old('options_present')
        ? (array) old('options', [])
        : ($editing
            ? $car->options->modelKeys()
            : []);
@endphp

<x-admin-layout>

    <h1 class="fw-bold">
        {{ $editing ? 'Modifica automobile' : 'Nuova automobile' }}
    </h1>

    <p class="text-secondary">
        {{ $editing ? $car->brand . ' ' . $car->model : 'Inserisci le informazioni della vettura.' }}
    </p>

    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i>
        Torna alle automobili
    </a>

    {{-- MESSAGGI DI ERRORE --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $editing ? route('admin.cars.update', $car->id) : route('admin.cars.store') }}">

        @csrf

        @if ($editing)
            @method('PUT')
        @endif

        {{-- DATI PRINCIPALI --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-car me-2"></i>
                Dati principali
            </h4>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Marca *</label>
                    <input type="text" name="brand" class="form-control"
                        value="{{ old('brand', $car->brand ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Modello *</label>
                    <input type="text" name="model" class="form-control"
                        value="{{ old('model', $car->model ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Versione</label>
                    <input type="text" name="version" class="form-control"
                        value="{{ old('version', $car->version ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Condizione del veicolo *</label>

                    <select name="vehicle_condition" class="form-select" required>

                        <option value="">Seleziona</option>

                        @foreach (['Nuovo', 'Usato', 'Km 0'] as $condition)
                            <option value="{{ $condition }}" @selected(old('vehicle_condition', $car->vehicle_condition ?? '') == $condition)>
                                {{ $condition }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">
                        Immatricolazione {{ !$editing ? '*' : '' }}
                    </label>

                    <input type="date" name="registration_date" class="form-control"
                        value="{{ old('registration_date', $editing ? $car->registration_date?->format('Y-m-d') : '') }}"
                        @required(!$editing)>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Chilometraggio *</label>
                    <input type="number" name="km" class="form-control" min="0"
                        value="{{ old('km', $car->km ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Prezzo (€) *</label>
                    <input type="number" name="price" class="form-control" min="0" step="0.01"
                        value="{{ old('price', $car->price ?? '') }}" required>
                </div>

            </div>

        </div>

        {{-- CARATTERISTICHE TECNICHE --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-gears me-2"></i>
                Caratteristiche tecniche
            </h4>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Alimentazione *</label>

                    <select name="fuel" class="form-select" required>
                        <option value="">Seleziona</option>

                        @foreach (['Benzina', 'Diesel', 'GPL', 'Metano', 'Ibrida', 'Elettrica', 'Idrogeno'] as $fuel)
                            <option value="{{ $fuel }}" @selected(old('fuel', $car->fuel ?? '') == $fuel)>
                                {{ $fuel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cambio *</label>

                    <select name="transmission" class="form-select" required>
                        <option value="">Seleziona</option>

                        @foreach (['Manuale', 'Automatico', 'Semiautomatico'] as $transmission)
                            <option value="{{ $transmission }}" @selected(old('transmission', $car->transmission ?? '') == $transmission)>
                                {{ $transmission }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Carrozzeria</label>

                    <select name="body_type" class="form-select">
                        <option value="">Seleziona</option>

                        @foreach (['City car', 'Berlina', 'Utilitaria', 'Hatchback', 'SUV', 'Crossover', 'Station wagon', 'Coupé', 'Sportiva', 'Cabrio', 'Monovolume', 'Pick-up', 'Furgone', 'Altro'] as $body)
                            <option value="{{ $body }}" @selected(old('body_type', $car->body_type ?? '') == $body)>
                                {{ $body }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Cilindrata (cm³)</label>
                    <input type="number" name="engine_capacity" class="form-control" min="0"
                        value="{{ old('engine_capacity', $car->engine_capacity ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label for="power-kw" class="form-label">Potenza</label>
                    <div class="input-group">
                        <input type="number" id="power-kw" name="power_kw" class="form-control"
                            min="1" step="1" value="{{ old('power_kw', $car->power_kw ?? '') }}"
                            aria-describedby="power-help">
                        <span class="input-group-text">kW /</span>
                        <output id="power-cv" for="power-kw" class="input-group-text" aria-live="polite">--</output>
                        <span class="input-group-text">CV</span>
                    </div>
                    <small id="power-help" class="text-secondary">Inserisci i kW del libretto. I CV sono automatici.</small>
                </div>

                <script>
                    (() => {
                        const kw = document.getElementById('power-kw');
                        const cv = document.getElementById('power-cv');

                        function updatePower() {
                            const value = kw.valueAsNumber;
                            cv.textContent = Number.isSafeInteger(value) && value >= 1
                                ? String(Math.round(value * 1.35962))
                                : '--';
                        }

                        kw.addEventListener('input', updatePower);
                        updatePower();
                    })();
                </script>

                <div class="col-md-4">
                    <label class="form-label">Classe ambientale</label>

                    <select name="euro_class" class="form-select">
                        <option value="">Seleziona</option>

                        @foreach (['Euro 0', 'Euro 1', 'Euro 2', 'Euro 3', 'Euro 4', 'Euro 5', 'Euro 6', 'Euro 6d-TEMP', 'Euro 6d', 'Euro 6e', 'Euro 7'] as $euro)
                            <option value="{{ $euro }}" @selected(old('euro_class', $car->euro_class ?? '') == $euro)>
                                {{ $euro }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Trazione</label>

                    <select name="drive_type" class="form-select">
                        <option value="">Seleziona</option>

                        @foreach (['Anteriore', 'Posteriore', 'Integrale'] as $drive)
                            <option value="{{ $drive }}" @selected(old('drive_type', $car->drive_type ?? '') == $drive)>
                                {{ $drive }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Numero porte</label>
                    <input type="number" name="doors" class="form-control" min="1"
                        value="{{ old('doors', $car->doors ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Numero posti</label>
                    <input type="number" name="seats" class="form-control" min="1"
                        value="{{ old('seats', $car->seats ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Colore *</label>
                    <input type="text" name="color" class="form-control"
                        value="{{ old('color', $car->color ?? '') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precedenti proprietari</label>
                    <input type="number" name="owners" class="form-control" min="0"
                        value="{{ old('owners', $car->owners ?? '') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Garanzia commerciale (mesi)</label>
                    <input type="number" name="warranty_months" class="form-control" min="0"
                        value="{{ old('warranty_months', $car->warranty_months ?? '') }}">
                </div>

            </div>

        </div>

        {{-- OPTIONAL E ACCESSORI --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-list-check me-2"></i>
                Optional e accessori
            </h4>

            <input type="hidden" name="options_present" value="1">

            <div class="accordion" id="optionsAccordion">

                @foreach ($options as $category => $categoryOptions)
                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#category{{ $loop->index }}" aria-expanded="false">

                                {{ $category === 'In evidenza' ? 'Storia del veicolo' : $category }}
                                ({{ $categoryOptions->count() }})

                            </button>

                        </h2>

                        <div id="category{{ $loop->index }}" class="accordion-collapse collapse">

                            <div class="accordion-body">

                                <div class="row g-3">

                                    @foreach ($categoryOptions as $option)
                                        <div class="col-12 col-md-6 col-xl-4">

                                            <label class="form-check">

                                                <input type="checkbox" name="options[]" value="{{ $option->id }}"
                                                    class="form-check-input" @checked(in_array($option->id, $selectedOptions))>

                                                {{ $option->name }}

                                            </label>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

        {{-- DESCRIZIONE DEL VEICOLO --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-file-lines me-2"></i>
                Descrizione del veicolo
            </h4>

            <textarea name="offer_notes" class="form-control" rows="6"
                placeholder="Descrivi le condizioni, la storia e le particolarità della vettura...">{{ old('offer_notes', $car->offer_notes ?? '') }}</textarea>

        </div>

        {{-- METODI DI ACQUISTO --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-handshake me-2"></i>
                Metodi di acquisto
            </h4>

            <textarea name="description" class="form-control" rows="6"
                placeholder="Condizioni di acquisto, finanziamenti, pagamenti e permute..." required>{{ old('description', $car->description ?? '') }}</textarea>

        </div>

        {{-- VALUTAZIONE DEL PREZZO --}}
        @php
            $ratingRanges = old('price_rating_ranges', $car->price_rating_ranges ?? []);
            $ratingRanges = is_array($ratingRanges) ? $ratingRanges : [];
            $ratingVisible = (bool) old('price_rating_visible', $car->price_rating_visible ?? false);
            $ratingBands = [
                ['name' => 'Super prezzo', 'color' => '#318b2b'],
                ['name' => 'Ottimo prezzo', 'color' => '#4caf45'],
                ['name' => 'Buon prezzo', 'color' => '#80c77b'],
                ['name' => 'Fascia 4', 'color' => '#cccccc'],
                ['name' => 'Fascia 5', 'color' => '#cccccc'],
            ];
        @endphp

        <div class="card shadow-sm p-4 mb-4" id="price-rating-editor">
            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-chart-simple me-2"></i>
                Valutazione del prezzo
            </h4>

            <input type="hidden" name="price_rating_visible" value="0">
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox"
                    id="price-rating-switch" name="price_rating_visible"
                    value="1" @checked($ratingVisible)>
                <label class="form-check-label" for="price-rating-switch">
                    Mostra valutazione del prezzo sul sito
                </label>
            </div>

            <div id="price-rating-fields">
                <p class="text-secondary small mb-3">
                    Inserisci il prezzo iniziale della prima fascia e il prezzo finale di ogni fascia.
                    Gli altri prezzi iniziali vengono calcolati automaticamente.
                </p>

                <div class="d-none d-md-block mb-2">
                    <div class="row g-2 small text-secondary fw-semibold">
                        <div class="col-md-4">Fascia</div>
                        <div class="col-md-4">Da (€)</div>
                        <div class="col-md-4">Fino a (€)</div>
                    </div>
                </div>

                @foreach ($ratingBands as $i => $band)
                    <div class="border rounded p-3 mb-2"
                        style="border-left: 6px solid {{ $band['color'] }} !important;">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-4 fw-semibold">
                                {{ $band['name'] }}
                            </div>

                            <div class="col-6 col-md-4">
                                @if ($i === 0)
                                    <label for="price-range-0" class="small d-block d-md-none">Da (€)</label>
                                    <input type="number" class="form-control rating-boundary"
                                        id="price-range-0" name="price_rating_ranges[0]"
                                        value="{{ $ratingRanges[0] ?? '' }}"
                                        min="1" step="1" inputmode="numeric"
                                        placeholder="Prezzo iniziale" aria-label="Super prezzo: da euro">
                                @else
                                    <span class="small d-block d-md-none">Da (€)</span>
                                    <div class="form-control bg-light text-secondary rating-start"
                                        data-start="{{ $i }}" aria-live="polite">--</div>
                                @endif
                            </div>

                            <div class="col-6 col-md-4">
                                <label for="price-range-{{ $i + 1 }}" class="small d-block d-md-none">Fino a (€)</label>
                                <input type="number" class="form-control rating-boundary"
                                    id="price-range-{{ $i + 1 }}" name="price_rating_ranges[{{ $i + 1 }}]"
                                    value="{{ $ratingRanges[$i + 1] ?? '' }}"
                                    min="1" step="1" inputmode="numeric"
                                    placeholder="Prezzo finale" aria-label="{{ $band['name'] }}: fino a euro">
                            </div>
                        </div>
                    </div>
                @endforeach

                <p id="price-rating-feedback" class="small mt-3 mb-0" aria-live="polite"></p>
            </div>

            @if ($errors->has('price_rating_ranges') || $errors->has('price_rating_ranges.*'))
                <p class="text-danger small mt-3 mb-0">
                    Controlla gli importi della valutazione del prezzo.
                </p>
            @endif
        </div>

        <script>
            (() => {
                const editor = document.getElementById('price-rating-editor');
                const toggle = editor.querySelector('#price-rating-switch');
                const boundaries = Array.from(editor.querySelectorAll('.rating-boundary'));
                const starts = editor.querySelectorAll('.rating-start');
                const feedback = editor.querySelector('#price-rating-feedback');
                const euro = new Intl.NumberFormat('it-IT', { maximumFractionDigits: 0 });

                function read(input) {
                    const value = input.valueAsNumber;
                    return input.value !== '' && Number.isSafeInteger(value) && value >= 1 ? value : null;
                }

                function update() {
                    const values = boundaries.map(read);

                    starts.forEach(start => {
                        const previous = values[Number(start.dataset.start)];
                        start.textContent = previous === null || !Number.isSafeInteger(previous + 1) ? '--' : euro.format(previous + 1);
                    });

                    let ordered = true;
                    boundaries.forEach((input, i) => {
                        input.required = toggle.checked;
                        input.setCustomValidity('');
                        if (i > 0 && values[i] !== null && values[i - 1] !== null && values[i] <= values[i - 1]) {
                            ordered = false;
                            if (toggle.checked) {
                                input.setCustomValidity('Inserisci un importo maggiore del limite precedente.');
                            }
                        }
                    });

                    if (!toggle.checked) {
                        feedback.className = 'small mt-3 mb-0 text-secondary';
                        feedback.textContent = 'Valutazione nascosta sul sito. Puoi preparare le fasce e salvarle.';
                    } else if (!ordered) {
                        feedback.className = 'small mt-3 mb-0 text-danger';
                        feedback.textContent = 'I prezzi finali devono essere in ordine crescente.';
                    } else if (values.some(value => value === null)) {
                        feedback.className = 'small mt-3 mb-0 text-secondary';
                        feedback.textContent = 'Completa i sei importi con valori interi maggiori di zero.';
                    } else {
                        feedback.className = 'small mt-3 mb-0 text-success';
                        feedback.textContent = 'Fasce complete. Salva le modifiche della vettura per confermare.';
                    }
                }

                toggle.addEventListener('change', update);
                boundaries.forEach(input => input.addEventListener('input', update));
                update();
            })();
        </script>

        {{-- PUBBLICAZIONE AUTOMOBILE --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-globe me-2"></i>
                Pubblicazione automobile
            </h4>

            <input type="hidden" name="available" value="0">

            <label class="form-check form-switch">

                <input type="checkbox" name="available" value="1" class="form-check-input"
                    @checked(old('available', $car->available ?? false))>

                Pubblica automobile sul sito

            </label>

            <small class="text-secondary mt-3">
                Se disattivato, il veicolo rimane salvato
                nel gestionale ma non è visibile ai clienti.
            </small>

        </div>

        {{-- PULSANTI FINALI --}}
        <div class="d-flex justify-content-end gap-3 mb-4">

            <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary">

                Annulla

            </a>

            <button type="submit" class="btn btn-dark">

                <i class="fa-solid fa-floppy-disk me-2"></i>

                {{ $editing ? 'Salva modifiche' : 'Salva automobile' }}

            </button>

        </div>

    </form>

</x-admin-layout>