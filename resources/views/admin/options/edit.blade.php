<x-admin-layout>
    <h1 class="fw-bold">Modifica optional</h1>
    <p class="text-secondary">{{ $option->name }}</p>

    <a href="{{ route('admin.options.index') }}" class="btn btn-outline-dark mb-4">
        <i class="fa-solid fa-arrow-left me-2"></i>Torna agli optional
    </a>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($option->cars_count > 0)
        <div class="alert alert-warning">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            Questo optional è associato a {{ $option->cars_count }} automobili.
            La modifica del nome o della categoria si rifletterà su tutte le vetture associate.
        </div>
    @endif

    <div class="card shadow-sm p-4 mb-4">
        <form method="POST" action="{{ route('admin.options.update', $option->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label for="optionName" class="form-label">Nome optional *</label>
                    <input id="optionName" type="text" name="name" class="form-control" maxlength="100"
                        value="{{ old('name', $option->name) }}" required>
                </div>
                <div class="col-12 col-lg-6">
                    <label for="optionCategory" class="form-label">Categoria *</label>
                    <input id="optionCategory" type="text" name="category" class="form-control" maxlength="100"
                        list="optionCategories" value="{{ old('category', $option->category) }}" required>
                    <datalist id="optionCategories">
                        @foreach ($categories as $item)
                            <option value="{{ $item }}"></option>
                        @endforeach
                        @if (!$categories->contains('In evidenza'))
                            <option value="In evidenza"></option>
                        @endif
                    </datalist>
                </div>
                <div class="col-12">
                    <small class="text-secondary">Puoi selezionare una categoria esistente o crearne una scrivendo un nuovo nome. “In evidenza” identifica la Storia del veicolo.</small>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.options.index') }}" class="btn btn-outline-secondary">Annulla</a>
                <button type="submit" class="btn btn-dark">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Salva modifiche
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>