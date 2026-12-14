<x-layout>

    {{-- PRESENTAZIONE AZIENDALE --}}
    <section class="container py-5" aria-labelledby="about-title">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-12 col-lg-6">
                <p class="text-secondary text-uppercase small fw-semibold mb-3" style="letter-spacing: .15em;">
                    FuscoNetti Auto Srl | Automotive &amp; Mobility
                </p>
                <h1 id="about-title" class="display-5 fw-bold mb-4">
                    La tua prossima auto.<br>Una scelta consapevole.
                </h1>
                <p class="lead text-secondary mb-3">
                    FuscoNetti Auto Srl nasce con un obiettivo: rendere la scelta della prossima automobile semplice, chiara e accessibile.
                </p>
                <p class="text-secondary mb-4">
                    Il nostro approccio mette al centro le esigenze di chi acquista. Vogliamo offrire informazioni comprensibili, un dialogo diretto e la possibilità di confrontare le vetture prima di prendere una decisione.
                </p>
                <a href="{{ route('cars.index') }}" class="btn btn-dark px-4 py-2">
                    Scopri le nostre automobili <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
            <div class="col-12 col-lg-6">
                <img src="{{ asset('media/showroom.webp') }}"
                     class="img-fluid w-100 rounded-3 shadow-sm"
                     style="aspect-ratio: 4 / 3; object-fit: cover;"
                     alt="Immagine illustrativa di uno showroom automobilistico">
            </div>
        </div>
    </section>

    {{-- I NOSTRI VALORI --}}
    <section class="bg-white border-top border-bottom py-5" aria-labelledby="values-title">
        <div class="container">
            <div class="text-center mb-5">
                <p class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing: .15em;">Il nostro approccio</p>
                <h2 id="values-title" class="fw-bold">Ciò in cui crediamo</h2>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="h-100 border-start border-dark border-3 ps-4 py-2">
                        <i class="fa-solid fa-eye fa-2x mb-3" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold">Trasparenza</h3>
                        <p class="text-secondary mb-0">Informazioni chiare sulle vetture e sulle condizioni commerciali, per valutare ogni proposta con consapevolezza.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="h-100 border-start border-dark border-3 ps-4 py-2">
                        <i class="fa-solid fa-handshake fa-2x mb-3" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold">Ascolto</h3>
                        <p class="text-secondary mb-0">Ogni automobilista ha esigenze diverse. Il dialogo è il punto di partenza per individuare la soluzione più adatta.</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="h-100 border-start border-dark border-3 ps-4 py-2">
                        <i class="fa-solid fa-car fa-2x mb-3" aria-hidden="true"></i>
                        <h3 class="h5 fw-bold">Semplicità</h3>
                        <p class="text-secondary mb-0">Un catalogo consultabile online, schede dettagliate e contatti diretti per approfondire le proposte che ti interessano.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SERVIZI E CONTATTI --}}
    <section class="container py-5" aria-labelledby="services-title">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-7">
                <h2 id="services-title" class="fw-bold mb-3">Dalla ricerca alla scelta</h2>
                <p class="text-secondary mb-3">
                    Consulta il catalogo per esplorare le vetture disponibili, confrontare caratteristiche, prezzi, fotografie e dotazioni.
                </p>
                <p class="text-secondary mb-0">
                    Per informazioni su disponibilità, eventuali permute, finanziamenti o altre condizioni di acquisto, fai riferimento alla scheda della singola automobile e ai recapiti commerciali.
                </p>
            </div>
            <div class="col-12 col-lg-5">
                <div class="bg-dark text-white rounded-3 p-4 p-lg-5">
                    <h3 class="h4 fw-bold mb-3">Parliamo della tua prossima auto</h3>
                    <p class="text-white-50 mb-4">Hai una domanda? Puoi contattare direttamente il nostro reparto commerciale.</p>
                    <a href="mailto:commerciale@fusconettisrl.it" class="btn btn-outline-light w-100 py-2">
                        <i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Contatta il reparto commerciale
                    </a>
                    <a href="https://www.google.com/maps/" target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-light w-100 py-2 mt-2" aria-label="Dove Siamo (nuova scheda)">
                        <i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>Dove Siamo
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-layout>