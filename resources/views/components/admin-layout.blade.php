<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestionale | FuscoNetti Auto Srl</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-light d-flex flex-column min-vh-100">

    {{-- NAVBAR AMMINISTRATIVA --}}
    <nav class="navbar navbar-dark bg-dark px-3">

        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">

            <img src="{{ asset('media/logo.webp') }}" width="45" class="rounded" alt="Logo FN">

            FN | Gestionale

        </a>

        <span class="text-white">

            <i class="fa-solid fa-user me-2"></i>
            {{ auth()->user()->name }}

        </span>

    </nav>

    <div class="container-fluid flex-grow-1 d-flex flex-column">

        <div class="row flex-grow-1">

            {{-- MENU LATERALE --}}
            <aside class="col-12 col-md-3 col-xl-2 bg-dark text-white p-3">

                <p class="text-white-50 small">
                    AMMINISTRAZIONE
                </p>

                <div class="nav nav-pills flex-column gap-2">

                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('admin.dashboard') ? 'bg-secondary' : '' }}">

                        <i class="fa-solid fa-gauge me-2"></i>
                        Dashboard

                    </a>

                    <a href="{{ route('admin.cars.index') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('admin.cars.*') ? 'bg-secondary' : '' }}">

                        <i class="fa-solid fa-car me-2"></i>
                        Automobili

                    </a>

                    <a href="{{ route('admin.options.index') }}"
                        class="nav-link text-white
                        {{ request()->routeIs('admin.options.*') ? 'bg-secondary' : '' }}">
                        <i class="fa-solid fa-list-check me-2"></i>
                        Optional
                    </a>

                    <span class="nav-link text-white-50">
                        <i class="fa-solid fa-envelope me-2"></i>
                        Richieste
                    </span>

                    <span class="nav-link text-white-50">
                        <i class="fa-solid fa-briefcase me-2"></i>
                        Candidature
                    </span>

                    <hr>

                    <a href="{{ route('home') }}" class="nav-link text-white">

                        <i class="fa-solid fa-globe me-2"></i>
                        Visualizza sito

                    </a>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <button type="submit" class="btn btn-outline-danger w-100 text-start">

                            <i class="fa-solid fa-right-from-bracket me-2"></i>
                            Esci

                        </button>

                    </form>

                </div>

            </aside>

            {{-- CONTENUTO PRINCIPALE --}}
            <main class="col-12 col-md-9 col-xl-10 p-4">

                {{ $slot }}

            </main>

        </div>

    </div>

    {{-- FOOTER AMMINISTRATIVO --}}
    <footer class="bg-dark text-white text-center py-3">

        <small>
            FN Gestionale |
            Developed by Stefano Minetti
        </small>

    </footer>

</body>

</html>