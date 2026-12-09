<x-admin-layout>

    <h1 class="fw-bold">Dashboard</h1>

    <p class="text-secondary">
        Benvenuto, {{ auth()->user()->name }}
    </p>

    <hr>

    <div class="card shadow-sm p-4 mt-4">

        <h4 class="fw-bold">

            <i class="fa-solid fa-shield-halved me-2"></i>
            Gestionale FuscoNetti Auto Srl

        </h4>

        <p class="text-secondary mb-0">
            Area riservata alla gestione della concessionaria.
        </p>

    </div>

</x-admin-layout>