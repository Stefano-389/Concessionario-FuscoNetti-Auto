<x-layout>

    {{-- PRESENTAZIONE --}}
    <section class="container py-5" aria-labelledby="careers-title">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-12 col-lg-7">
                <p class="text-secondary text-uppercase small fw-semibold mb-3" style="letter-spacing: .15em;">
                    FuscoNetti Auto Srl | Automotive &amp; Mobility
                </p>
                <h1 id="careers-title" class="display-5 fw-bold mb-4">Lavora con noi</h1>
                <p class="lead text-secondary">
                    Ti appassiona il mondo dell'automobile? Presentaci il tuo percorso professionale.
                </p>
                <p class="text-secondary mb-0">
                    Puoi inviarci una candidatura spontanea, indicando le tue competenze e l'ambito lavorativo di tuo interesse. Valuteremo il tuo profilo in base alle eventuali esigenze aziendali.
                </p>
            </div>
            <div class="col-12 col-lg-5">
                <div class="bg-dark text-white rounded-3 p-4 p-lg-5">
                    <i class="fa-solid fa-briefcase fa-2x mb-3" aria-hidden="true"></i>
                    <h2 class="h4 fw-bold mb-3">Invia la tua candidatura</h2>
                    <p class="text-white-50 mb-4">
                        Scrivi una breve presentazione e allega il curriculum direttamente alla tua email.
                    </p>
                    <a href="mailto:curriculum@fusconettisrl.it?subject=Candidatura%20spontanea"
                       class="btn btn-light w-100 py-2">
                        <i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Invia il tuo CV
                    </a>
                    <p class="small mt-3 mb-0 text-break">curriculum@fusconettisrl.it</p>
                    <p class="small mt-2 mb-0">Prima di inviare la candidatura, consulta l'<a href="{{ route('privacy') }}#trattamenti" class="link-light">informativa sul trattamento dei dati personali</a>.</p>
                    <p class="small text-white-50 mt-2 mb-0">Recapito dimostrativo. Non inviare dati personali finché non sarà confermato.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- INDICAZIONI PER LA CANDIDATURA --}}
    <section class="bg-white border-top border-bottom py-5" aria-labelledby="application-title">
        <div class="container">
            <h2 id="application-title" class="h3 fw-bold mb-4">Come candidarti</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="border-start border-dark border-3 ps-4 h-100">
                        <h3 class="h5 fw-bold">01. Presentati</h3>
                        <p class="text-secondary mb-0">Raccontaci brevemente chi sei e quali attività ti interessano.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="border-start border-dark border-3 ps-4 h-100">
                        <h3 class="h5 fw-bold">02. Allega il CV</h3>
                        <p class="text-secondary mb-0">Inserisci le esperienze e le competenze pertinenti, evitando dati personali non necessari.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="border-start border-dark border-3 ps-4 h-100">
                        <h3 class="h5 fw-bold">03. Invia l'email</h3>
                        <p class="text-secondary mb-0">Il pulsante apre il programma di posta configurato sul tuo dispositivo.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>