<x-layout>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-12 col-md-6 col-lg-4">

                <div class="card shadow-sm p-4">

                    {{-- LOGO E TITOLO --}}
                    <div class="text-center mb-4">

                        <img src="{{ asset('media/logo.webp') }}"
                            width="80"
                            class="rounded mb-3"
                            alt="FuscoNetti Auto Srl">

                        <h2 class="fw-bold">Area riservata</h2>

                        <p class="text-secondary">
                            FuscoNetti Auto Srl
                        </p>

                    </div>

                    {{-- FORM LOGIN --}}
                    <form method="POST" action="{{ route('login.submit') }}">

                        @csrf

                        {{-- EMAIL --}}
                        <div class="mb-3">

                            <label for="email" class="form-label">
                                Indirizzo email
                            </label>

                            <input type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                                autofocus>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-4">

                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="current-password"
                                required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        {{-- PULSANTE ACCESSO --}}
                        <button type="submit"
                            class="btn btn-dark w-100">

                            <i class="fa-solid fa-lock me-2"></i>
                            Accedi al gestionale

                        </button>

                    </form>

                    <hr>

                    <a href="{{ route('home') }}"
                        class="btn btn-outline-secondary w-100">

                        <i class="fa-solid fa-arrow-left me-2"></i>
                        Torna al sito

                    </a>

                    <p class="text-center text-secondary small mt-3 mb-0">
                        Accesso riservato al personale autorizzato.
                    </p>

                </div>

            </div>

        </div>

    </div>

</x-layout>