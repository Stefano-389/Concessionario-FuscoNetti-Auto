<footer class="footer-custom border-top py-4">

    <div class="container">

        <div class="row g-4">

            {{-- LOGO AZIENDALE --}}
            <div class="col-12 col-md-6 col-lg-3 text-center">

                <img src="{{ asset('media/logo.webp') }}"
                     alt="FuscoNetti Auto"
                     width="110"
                     class="rounded mb-3">

                <h5>FuscoNetti Auto Srl</h5>
                <p>Automotive & Mobility</p>

            </div>

            {{-- CONTATTI --}}
            <div class="col-12 col-md-6 col-lg-3 footer-column">

                <h5 class="mb-3">Contatti</h5>

                <p>Sede operativa: Via Roma, 42 - 10121 Torino (TO)</p>
                <p>Telefono: +39 011 1234567</p>
                <p>Email: info@fusconettisrl.it</p>

                <p class="fw-semibold mt-3">Orari di apertura</p>

                <p>Lunedì - Venerdì: 9:00 - 19:00</p>
                <p>Sabato: 9:30 - 18:30</p>
                <p>Domenica: Chiuso</p>

            </div>

            {{-- DATI SOCIETARI --}}
            <div class="col-12 col-md-6 col-lg-3 footer-column">

                <h5 class="mb-3">Dati societari</h5>

                <p>FuscoNetti Auto Srl</p>
                <p>Sede legale: Via Roma, 42 - 10121 Torino</p>
                <p>C.F. / P. IVA: 12345670019</p>
                <p>Registro imprese: N. 12345670019</p>
                <p>REA: TO - 1234567</p>

            </div>

                {{-- SOCIAL NETWORK --}}
            <div class="col-12 col-md-6 col-lg-3 footer-column">

                <h5 class="mb-3">Seguici</h5>

                <div class="d-flex gap-2">

                    <span class="btn btn-dark flex-fill py-2" title="Facebook">
                        <i class="fa-brands fa-facebook-f fs-4"></i>
                    </span>

                    <span class="btn btn-dark flex-fill py-2" title="Instagram">
                        <i class="fa-brands fa-instagram fs-4"></i>
                    </span>

                    <span class="btn btn-dark flex-fill py-2" title="YouTube">
                        <i class="fa-brands fa-youtube fs-4"></i>
                    </span>

                </div>

                {{-- AUTOSCOUT24 --}}
                <hr class="my-3">

                <p class="fw-semibold">Le nostre auto anche su</p>

                <a href="https://www.autoscout24.it/"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-warning w-100 fw-bold py-2">

                    AutoScout24
                    <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i>

                </a>

            </div>

            </div>

        <hr class="my-4">

        {{-- COPYRIGHT --}}
        <div class="d-flex flex-column flex-md-row
                    justify-content-between small">

            <p class="mb-1">
                &copy; {{ date('Y') }} FuscoNetti Auto Srl.
                Tutti i diritti riservati.
            </p>

            <p class="mb-1">
                Designed & Developed by
                <strong>Stefano Minetti</strong>
            </p>

        </div>

    </div>

</footer>