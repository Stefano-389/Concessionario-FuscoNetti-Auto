<x-admin-layout>

    <h1 class="fw-bold">Nuova automobile</h1>

    <p class="text-secondary">
        Inserisci le informazioni della vettura.
    </p>

    <a href="{{ route('admin.cars.index') }}"
        class="btn btn-outline-dark mb-4">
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

    <form method="POST" action="{{ route('admin.cars.store') }}">

        @csrf

        {{-- DATI PRINCIPALI --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-car me-2"></i>
                Dati principali
            </h4>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Marca *</label>
                    <input type="text" name="brand"
                        class="form-control"
                        value="{{ old('brand') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Modello *</label>
                    <input type="text" name="model"
                        class="form-control"
                        value="{{ old('model') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Versione</label>
                    <input type="text" name="version"
                        class="form-control"
                        value="{{ old('version') }}">
                </div>

                {{-- CONDIZIONE DEL VEICOLO --}}
                <div class="col-md-4">

                    <label class="form-label">
                        Condizione del veicolo *
                    </label>

                    <select name="vehicle_condition"
                        class="form-select" required>

                        <option value="">Seleziona</option>

                        @foreach (['Nuovo', 'Usato', 'Km 0'] as $condition)

                            <option value="{{ $condition }}"
                                @selected(old('vehicle_condition') == $condition)>
                                {{ $condition }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">
                    <label class="form-label">Immatricolazione *</label>
                    <input type="date" name="registration_date"
                        class="form-control"
                        value="{{ old('registration_date') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Chilometraggio *</label>
                    <input type="number" name="km"
                        class="form-control" min="0"
                        value="{{ old('km') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Prezzo (€) *</label>
                    <input type="number" name="price"
                        class="form-control" min="0" step="0.01"
                        value="{{ old('price') }}" required>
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

                            <option value="{{ $fuel }}"
                                @selected(old('fuel') == $fuel)>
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

                            <option value="{{ $transmission }}"
                                @selected(old('transmission') == $transmission)>
                                {{ $transmission }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">

                    <label class="form-label">Carrozzeria</label>

                    <select name="body_type" class="form-select">

                        <option value="">Seleziona</option>

                        @foreach (['City car', 'Berlina', 'Utilitaria', 'SUV', 'Crossover', 'Station wagon', 'Coupé', 'Cabrio', 'Monovolume', 'Pick-up', 'Furgone', 'Altro'] as $body)

                            <option value="{{ $body }}"
                                @selected(old('body_type') == $body)>
                                {{ $body }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">
                    <label class="form-label">Cilindrata (cm³)</label>
                    <input type="number" name="engine_capacity"
                        class="form-control" min="0"
                        value="{{ old('engine_capacity') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Potenza (kW)</label>
                    <input type="number" name="power_kw"
                        class="form-control" min="1"
                        value="{{ old('power_kw') }}">
                </div>

                <div class="col-md-4">

                    <label class="form-label">Classe ambientale</label>

                    <select name="euro_class" class="form-select">

                        <option value="">Seleziona</option>

                        @foreach (['Euro 0', 'Euro 1', 'Euro 2', 'Euro 3', 'Euro 4', 'Euro 5', 'Euro 6', 'Euro 6d-TEMP', 'Euro 6d', 'Euro 6e', 'Euro 7'] as $euro)

                            <option value="{{ $euro }}"
                                @selected(old('euro_class') == $euro)>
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

                            <option value="{{ $drive }}"
                                @selected(old('drive_type') == $drive)>
                                {{ $drive }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4">
                    <label class="form-label">Numero porte</label>
                    <input type="number" name="doors"
                        class="form-control" min="1"
                        value="{{ old('doors') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Numero posti</label>
                    <input type="number" name="seats"
                        class="form-control" min="1"
                        value="{{ old('seats') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Colore *</label>
                    <input type="text" name="color"
                        class="form-control"
                        value="{{ old('color') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Precedenti proprietari</label>
                    <input type="number" name="owners"
                        class="form-control" min="0"
                        value="{{ old('owners') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Garanzia commerciale (mesi)</label>
                    <input type="number" name="warranty_months"
                        class="form-control" min="0"
                        value="{{ old('warranty_months') }}">
                </div>

            </div>

        </div>

        {{-- OPTIONAL E ACCESSORI --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-list-check me-2"></i>
                Optional e accessori
            </h4>

            <div class="accordion" id="optionsAccordion">

                @foreach ($options as $category => $categoryOptions)

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#category{{ $loop->index }}"
                                aria-expanded="false">

                                {{ $category }}
                                ({{ $categoryOptions->count() }})

                            </button>

                        </h2>

                        <div id="category{{ $loop->index }}"
                            class="accordion-collapse collapse">

                            <div class="accordion-body">

                                <div class="row g-3">

                                    @foreach ($categoryOptions as $option)

                                        <div class="col-12 col-md-6 col-xl-4">

                                            <label class="form-check">

                                                <input type="checkbox"
                                                    name="options[]"
                                                    value="{{ $option->id }}"
                                                    class="form-check-input"
                                                    @checked(in_array($option->id, old('options', [])))>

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

        {{-- DESCRIZIONE --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-file-lines me-2"></i>
                Descrizione
            </h4>

            <textarea name="description"
                class="form-control"
                rows="6"
                placeholder="Descrizione della vettura, condizioni di acquisto, pagamenti e permute..."
                required>{{ old('description') }}</textarea>

        </div>

        {{-- INFORMAZIONI COMMERCIALI --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                <i class="fa-solid fa-star me-2"></i>
                Informazioni commerciali aggiuntive
            </h4>

            <textarea name="offer_notes"
                class="form-control"
                rows="4"
                placeholder="Eventuali promozioni, extra sconti o informazioni aggiuntive...">{{ old('offer_notes') }}</textarea>

        </div>

        {{-- DISPONIBILITÀ --}}
        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold mb-3">
                Disponibilità
            </h4>

            <input type="hidden" name="available" value="0">

            <label class="form-check form-switch">

                <input type="checkbox"
                    name="available"
                    value="1"
                    class="form-check-input"
                    @checked(old('available', 1))>

                Automobile disponibile

            </label>

        </div>

        {{-- PULSANTI FINALI --}}
        <div class="d-flex justify-content-end gap-3 mb-4">

            <a href="{{ route('admin.cars.index') }}"
                class="btn btn-outline-secondary">

                Annulla

            </a>

            <button type="submit" class="btn btn-dark">

                <i class="fa-solid fa-floppy-disk me-2"></i>
                Salva automobile

            </button>

        </div>

    </form>

</x-admin-layout>