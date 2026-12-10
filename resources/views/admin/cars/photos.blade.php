<x-admin-layout>
    <style>
        .photo-handle { cursor: grab; user-select: none; -webkit-user-select: none; }
        .photo-handle:active { cursor: grabbing; }
        .photo-grip { touch-action: none; }
        .photo-ghost { opacity: .35; }
        .photo-thumb { aspect-ratio: 4 / 3; object-fit: cover; width: 100%; }
        .photo-savebar { position: sticky; bottom: 0; z-index: 5; }
    </style>

    <h1 class="fw-bold">Gestione fotografie</h1>
    <p class="text-secondary">{{ $car->brand }} {{ $car->model }} {{ $car->version }}</p>

    <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-dark mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i> Torna alle automobili
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <small>Se avevi selezionato nuovi file, selezionali di nuovo prima di salvare.</small>
        </div>
    @endif

    @php
        $photos = [];
        if ($car->img) {
            $photos[] = ['key' => 'cover', 'url' => route('cars.photo', [$car->id, 'cover'])];
        }
        foreach ($car->images as $image) {
            $photos[] = ['key' => (string) $image->id, 'url' => route('cars.photo', [$car->id, $image->id])];
        }
    @endphp

    {{-- UN SOLO FORM PER TUTTE LE MODIFICHE --}}
    <form id="galleryForm" action="{{ route('admin.cars.photos.reorder', $car->id) }}"
        method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="gallery_present" id="galleryPresent" value="0">
        <input type="hidden" name="snapshot" value="{{ $gallerySnapshot }}">
        <div id="orderFields"></div>

        <div class="card shadow-sm p-4 mb-4">
            <h4 class="fw-bold mb-3"><i class="fa-solid fa-cloud-arrow-up me-2"></i> Aggiungi fotografie</h4>
            <p class="text-secondary mb-2" id="photoCount" aria-live="polite">{{ count($photos) }} fotografie su 20.</p>
            <input id="photoPicker" type="file" class="form-control mb-2" accept=".jpg,.jpeg,.png,.webp" multiple>
            {{-- Il campo inviato al server contiene soltanto i file rimasti nella galleria. --}}
            <input id="photoFiles" type="file" name="photos[]" multiple hidden>
            <small class="text-secondary">JPG, JPEG, PNG e WebP. Massimo 15 MB per foto. Le nuove foto appaiono subito qui sotto: puoi ordinarle o rimuoverle prima di salvare.</small>
            <div id="selectionError" class="alert alert-danger mt-3 mb-0 d-none" role="alert"></div>
        </div>

        <div class="card shadow-sm p-4 mb-4">
            <h4 class="fw-bold mb-2"><i class="fa-solid fa-images me-2"></i> Fotografie e copertina</h4>
            <p class="text-secondary">Trascina per riordinare. La prima foto è la copertina; la stellina verde sposta una foto al primo posto. Il cestino rimuove la foto dalla selezione. Tutte le modifiche diventano definitive solo quando salvi.</p>

            <button type="submit" id="saveTop" class="btn btn-dark mb-3 align-self-start" disabled>
                <i class="fa-solid fa-floppy-disk me-2"></i> Salva modifiche
            </button>

            <div id="galleryGrid" class="row g-3">
                @foreach ($photos as $photo)
                    <div class="col-6 col-md-4 col-xl-3 photo-item" data-key="{{ $photo['key'] }}">
                        <div class="card shadow-sm h-100">
                            <img src="{{ $photo['url'] }}" class="card-img-top photo-thumb photo-handle" alt="Fotografia automobile" draggable="false">
                            <div class="card-body p-2 text-center">
                                <div class="photo-handle photo-grip small text-secondary mb-1"><i class="fa-solid fa-grip-lines me-1"></i> Trascina</div>
                                <span class="photo-label badge {{ $loop->first ? 'bg-success' : 'bg-secondary' }} mb-2">{{ $loop->first ? 'Copertina' : 'Fotografia ' . $loop->iteration }}</span>
                                <div class="d-flex flex-wrap justify-content-center gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-move="-1" title="Sposta prima" aria-label="Sposta prima"><i class="fa-solid fa-arrow-left"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-move="1" title="Sposta dopo" aria-label="Sposta dopo"><i class="fa-solid fa-arrow-right"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-success" data-cover title="Imposta come copertina" aria-label="Imposta come copertina"><i class="fa-solid fa-star"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-remove title="Elimina fotografia" aria-label="Elimina fotografia"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <p id="emptyGallery" class="text-secondary mb-0 {{ count($photos) ? 'd-none' : '' }}">Nessuna fotografia presente.</p>
            <p id="dragUnavailable" class="alert alert-warning d-none mt-3 mb-0">Trascinamento non disponibile. Puoi utilizzare le frecce.</p>
        </div>

        {{-- COMANDI SEMPRE VISIBILI, ANCHE IN FONDO ALLA GALLERIA --}}
        <div class="card shadow-sm p-3 photo-savebar">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="submit" id="saveBottom" class="btn btn-dark" disabled>
                    <i class="fa-solid fa-floppy-disk me-2"></i> Salva modifiche
                </button>
                <button type="button" id="resetGallery" class="btn btn-outline-secondary" disabled>Annulla modifiche</button>
                <span id="galleryStatus" class="small text-secondary" aria-live="polite">Nessuna modifica da salvare.</span>
            </div>
        </div>
        <noscript><div class="alert alert-warning mt-3">Attiva JavaScript per gestire le fotografie.</div></noscript>
    </form>

    <template id="newPhotoTemplate">
        <div class="col-6 col-md-4 col-xl-3 photo-item">
            <div class="card shadow-sm h-100">
                <img class="card-img-top photo-thumb photo-handle" alt="Anteprima fotografia" draggable="false">
                <div class="card-body p-2 text-center">
                    <div class="photo-handle photo-grip small text-secondary mb-1"><i class="fa-solid fa-grip-lines me-1"></i> Trascina</div>
                    <span class="photo-label badge bg-secondary mb-2"></span>
                    <div class="small text-truncate file-name mb-2"></div>
                    <div class="d-flex flex-wrap justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-move="-1" aria-label="Sposta prima"><i class="fa-solid fa-arrow-left"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-move="1" aria-label="Sposta dopo"><i class="fa-solid fa-arrow-right"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-success" data-cover aria-label="Imposta come copertina"><i class="fa-solid fa-star"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-remove aria-label="Rimuovi dalla selezione"><i class="fa-solid fa-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <script src="{{ asset('vendor/sortablejs/Sortable.min.js') }}"></script>
    <script>
        (() => {
            const form = document.getElementById('galleryForm');
            const grid = document.getElementById('galleryGrid');
            const picker = document.getElementById('photoPicker');
            const fileInput = document.getElementById('photoFiles');
            const fields = document.getElementById('orderFields');
            const saveButtons = [document.getElementById('saveTop'), document.getElementById('saveBottom')];
            const reset = document.getElementById('resetGallery');
            const status = document.getElementById('galleryStatus');
            const error = document.getElementById('selectionError');
            const original = Array.from(grid.children).map(item => item.dataset.key);
            let dirty = false;
            let invalid = false;
            let removedCount = 0;
            let submitting = false;

            function sync() {
                const items = Array.from(grid.children);
                const newFiles = [];
                const keys = [];
                fields.replaceChildren();
                items.forEach((item, index) => {
                    const first = index === 0;
                    const label = item.querySelector('.photo-label');
                    label.textContent = first ? 'Copertina' : 'Fotografia ' + (index + 1);
                    label.classList.toggle('bg-success', first);
                    label.classList.toggle('bg-secondary', !first);
                    item.querySelector('[data-move="-1"]').disabled = first;
                    item.querySelector('[data-move="1"]').disabled = index === items.length - 1;
                    item.querySelector('[data-cover]').disabled = first;

                    if (item.photoFile) newFiles.push(item.photoFile);
                    // Usa indici numerici per i nuovi file, nello stesso ordine del form.
                    const finalKey = item.photoFile ? 'new:' + (newFiles.length - 1) : item.dataset.key;
                    keys.push(finalKey);
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'order[]';
                    input.value = finalKey;
                    fields.append(input);
                });

                removedCount = original.filter(key => !keys.includes(key)).length;
                dirty = keys.join(',') !== original.join(',') || newFiles.length > 0;
                let message = '';
                if (items.length > 20) message = 'Massimo 20 fotografie. Rimuovi quelle in eccesso.';
                else if (newFiles.some(file => file.size > 15 * 1024 * 1024)) message = 'Una o più fotografie superano 15 MB.';
                else if (newFiles.some(file => !/\.(jpe?g|png|webp)$/i.test(file.name))) message = 'Seleziona solo immagini JPG, JPEG, PNG o WebP.';

                try {
                    if (newFiles.length === 0) fileInput.value = '';
                    else {
                        const transfer = new DataTransfer();
                        newFiles.forEach(file => transfer.items.add(file));
                        fileInput.files = transfer.files;
                    }
                } catch (exception) {
                    message = 'Il browser non supporta la selezione riordinabile. Usa una versione recente di Chrome, Edge o Safari.';
                }

                fileInput.disabled = newFiles.length === 0;
                invalid = Boolean(message);
                document.getElementById('galleryPresent').value = invalid ? '0' : '1';
                error.textContent = message;
                error.classList.toggle('d-none', !invalid);
                document.getElementById('photoCount').textContent = items.length + ' fotografie su 20.';
                document.getElementById('emptyGallery').classList.toggle('d-none', items.length > 0);
                status.textContent = dirty ? 'Modifiche non salvate' + (removedCount ? ' · ' + removedCount + ' da eliminare' : '') + '.' : 'Nessuna modifica da salvare.';
                saveButtons.forEach(button => { button.disabled = !dirty || invalid || submitting; });
                reset.disabled = !dirty || submitting;
            }

            picker.addEventListener('change', () => {
                for (const file of Array.from(picker.files)) {
                    const item = document.getElementById('newPhotoTemplate').content.firstElementChild.cloneNode(true);
                    item.photoFile = file;
                    item.previewUrl = URL.createObjectURL(file);
                    item.querySelector('img').src = item.previewUrl;
                    item.querySelector('.file-name').textContent = file.name;
                    grid.append(item);
                }
                picker.value = '';
                sync();
            });

            grid.addEventListener('click', event => {
                const button = event.target.closest('button');
                if (!button || submitting) return;
                const item = button.closest('.photo-item');
                if (!item) return;
                if (button.hasAttribute('data-remove')) {
                    if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
                    item.remove();
                } else if (button.hasAttribute('data-cover')) {
                    grid.prepend(item);
                } else if (button.hasAttribute('data-move')) {
                    if (button.dataset.move === '-1' && item.previousElementSibling) item.previousElementSibling.before(item);
                    if (button.dataset.move === '1' && item.nextElementSibling) item.nextElementSibling.after(item);
                }
                sync();
            });

            if (window.Sortable) {
                window.Sortable.create(grid, {
                    draggable: '.photo-item', handle: '.photo-handle', animation: 150,
                    ghostClass: 'photo-ghost', forceFallback: true, fallbackOnBody: true,
                    fallbackTolerance: 4, delay: 150, delayOnTouchOnly: true,
                    touchStartThreshold: 4, onEnd: sync
                });
            } else {
                document.getElementById('dragUnavailable').classList.remove('d-none');
            }

            reset.addEventListener('click', () => {
                if (confirm('Annullare tutte le modifiche non salvate?')) {
                    dirty = false;
                    window.location.reload();
                }
            });

            form.addEventListener('submit', event => {
                sync();
                if (!dirty || invalid || submitting) {
                    event.preventDefault();
                    return;
                }
                if (removedCount && !confirm('Eliminare definitivamente ' + removedCount + ' fotografie e salvare le altre modifiche?')) {
                    event.preventDefault();
                    return;
                }
                submitting = true;
                saveButtons.forEach(button => { button.disabled = true; });
                reset.disabled = true;
                status.textContent = 'Salvataggio in corso...';
            });

            window.addEventListener('beforeunload', event => {
                if (dirty && !submitting) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            });
            sync();
        })();
    </script>
</x-admin-layout>