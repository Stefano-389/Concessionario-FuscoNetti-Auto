<nav class="navbar navbar-expand-xl bg-dark" data-bs-theme="dark">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2 text-wrap" style="min-width: 0; max-width: calc(100% - 72px);"
           href="{{ route('home') }}">
            <img src="{{ asset('media/logo.webp') }}"
                alt="Logo FuscoNetti" width="60" height="60" class="flex-shrink-0">

            <span>FuscoNetti Auto Srl</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Apri menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav mx-auto text-nowrap">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cars.index') }}">
                        Automobili
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                       href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>
                        Chi siamo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('careers') ? 'active' : '' }}"
                       href="{{ route('careers') }}" @if(request()->routeIs('careers')) aria-current="page" @endif>
                        Lavora con noi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faq') ? 'active' : '' }}"
                       href="{{ route('faq') }}" @if(request()->routeIs('faq')) aria-current="page" @endif>
                        FAQ
                    </a>
                </li>
            </ul>

            <form class="d-flex" method="GET"
                  action="{{ route('cars.index') }}">

                <input class="form-control me-2" type="search"
                       name="search" placeholder="Cerca auto..."
                       aria-label="Cerca automobile">

                <button class="btn btn-outline-light" type="submit">
                    Cerca
                </button>

            </form>

        </div>
    </div>
</nav>