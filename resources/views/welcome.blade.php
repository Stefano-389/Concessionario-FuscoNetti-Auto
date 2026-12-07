<x-layout>

    <x-carousel />

    <div class="container py-5 text-center">

        <h1 class="display-4 fw-bold">
            FuscoNetti Auto Srl
        </h1>

        <p class="lead">
            La tua prossima auto ti aspetta.
        </p>

        <a href="{{ route('cars.index') }}" class="btn btn-dark">
            Scopri le nostre auto
        </a>

    </div>

</x-layout>