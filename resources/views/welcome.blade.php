<x-layout>

    {{-- CAROSELLO E PRESENTAZIONE --}}
    <x-carousel />

    <section class="container text-center py-5" aria-labelledby="home-title">
        <h1 id="home-title" class="display-5 fw-bold mb-3">FuscoNetti Auto Srl</h1>
        <p class="lead mb-4">La tua prossima auto ti aspetta.</p>
        <a href="{{ route('cars.index') }}" class="btn btn-dark px-4 py-2">Scopri le nostre auto</a>
    </section>

    {{-- SERVIZI COMMERCIALI --}}
    <section class="bg-white border-top border-bottom py-5" aria-labelledby="home-services-title">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-12 col-lg-6">
                    <p class="text-secondary text-uppercase small fw-semibold mb-2" style="letter-spacing: .15em;">I nostri servizi</p>
                    <h2 id="home-services-title" class="h3 fw-bold mb-4">Come possiamo aiutarti?</h2>

                    <div class="accordion accordion-flush border-top border-bottom" id="homeServicesAccordion"
                         style="--bs-accordion-active-color: #212529; --bs-accordion-active-bg: #f5f5f5; --bs-accordion-btn-active-icon: var(--bs-accordion-btn-icon); --bs-accordion-btn-focus-box-shadow: inset 0 0 0 2px #6c757d;">

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="homeBuyTitle">
                                <button class="accordion-button fw-semibold py-3" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#homeBuy" aria-expanded="true" aria-controls="homeBuy">
                                    <i class="fa-solid fa-key me-3" aria-hidden="true"></i>
                                    Cerchi una nuova auto?
                                </button>
                            </h3>
                            <div id="homeBuy" class="accordion-collapse collapse show" aria-labelledby="homeBuyTitle" data-bs-parent="#homeServicesAccordion">
                                <div class="accordion-body text-secondary">
                                    <p class="mb-3">Esplora il nostro catalogo, confronta le caratteristiche delle vetture e scopri le proposte più adatte alle tue esigenze. Il reparto commerciale è a disposizione per approfondire ogni annuncio.</p>
                                    <a href="{{ route('cars.index') }}" class="btn btn-outline-dark btn-sm">Consulta il catalogo <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="homeSellTitle">
                                <button class="accordion-button collapsed fw-semibold py-3" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#homeSell" aria-expanded="false" aria-controls="homeSell">
                                    <i class="fa-solid fa-handshake me-3" aria-hidden="true"></i>
                                    Vuoi vendere la tua auto?
                                </button>
                            </h3>
                            <div id="homeSell" class="accordion-collapse collapse" aria-labelledby="homeSellTitle" data-bs-parent="#homeServicesAccordion">
                                <div class="accordion-body text-secondary">
                                    <p class="mb-3">Se stai pensando di vendere la tua vettura o di utilizzarla per una permuta, contattaci indicando marca, modello, anno e chilometraggio. Valuteremo insieme le possibilità disponibili.</p>
                                    <a href="mailto:commerciale@fusconettisrl.it?subject=Informazioni%20vendita%20o%20permuta" class="btn btn-outline-dark btn-sm"><i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Contatta il reparto commerciale</a>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header" id="homeDriveTitle">
                                <button class="accordion-button collapsed fw-semibold py-3" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#homeDrive" aria-expanded="false" aria-controls="homeDrive">
                                    <i class="fa-solid fa-car me-3" aria-hidden="true"></i>
                                    Desideri prenotare un test drive?
                                </button>
                            </h3>
                            <div id="homeDrive" class="accordion-collapse collapse" aria-labelledby="homeDriveTitle" data-bs-parent="#homeServicesAccordion">
                                <div class="accordion-body text-secondary">
                                    <p class="mb-3">Vuoi conoscere meglio una vettura prima di scegliere? Indica l'auto che ti interessa e contatta il reparto commerciale per verificare la disponibilità e concordare un appuntamento.</p>
                                    <a href="mailto:commerciale@fusconettisrl.it?subject=Richiesta%20test%20drive" class="btn btn-outline-dark btn-sm"><i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Richiedi un appuntamento</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <p class="text-secondary text-uppercase small fw-semibold mb-2" style="letter-spacing: .15em;">Automotive &amp; Mobility</p>
                    <h2 class="h3 fw-bold mb-4">La tua auto, la nostra passione.</h2>
                    <p class="text-secondary mb-3">Ogni automobilista ha esigenze diverse. Per questo vogliamo rendere la ricerca della prossima vettura un percorso semplice, con informazioni chiare e un confronto diretto con il nostro team.</p>
                    <p class="text-secondary mb-4">Dalle caratteristiche tecniche alle condizioni commerciali, consulta le nostre proposte e approfondisci gli aspetti che contano per te.</p>
                    <p class="fw-semibold mb-4">Trasparenza, ascolto e professionalità.</p>
                    <div class="d-grid d-sm-flex flex-wrap gap-2">
                        <a href="{{ route('about') }}" class="btn btn-dark px-3 py-2">Scopri chi siamo</a>
                        <a href="{{ route('faq') }}" class="btn btn-outline-dark px-3 py-2">Domande frequenti</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- VANTAGGI AZIENDALI --}}
    <section class="container py-5" aria-labelledby="home-benefits-title">
        <div class="text-center mb-5">
            <p class="text-secondary text-uppercase small fw-semibold mb-2" style="letter-spacing: .15em;">Il nostro approccio</p>
            <h2 id="home-benefits-title" class="fw-bold">Perché scegliere noi</h2>
        </div>
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="h-100 border-start border-dark border-3 ps-3 py-2">
                    <i class="fa-solid fa-wallet fa-2x mb-3" aria-hidden="true"></i>
                    <h3 class="h5 fw-bold">Finanziamenti</h3>
                    <p class="text-secondary mb-0">Valuta direttamente in sede le soluzioni di finanziamento e le condizioni più adatte alle tue esigenze.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="h-100 border-start border-dark border-3 ps-3 py-2">
                    <i class="fa-solid fa-car fa-2x mb-3" aria-hidden="true"></i>
                    <h3 class="h5 fw-bold">Multimarca</h3>
                    <p class="text-secondary mb-0">Confronta marche, modelli e allestimenti nel catalogo delle automobili disponibili.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="h-100 border-start border-dark border-3 ps-3 py-2">
                    <i class="fa-solid fa-comments fa-2x mb-3" aria-hidden="true"></i>
                    <h3 class="h5 fw-bold">Consulenza</h3>
                    <p class="text-secondary mb-0">Un dialogo diretto con il reparto commerciale per approfondire le proposte che ti interessano.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="h-100 border-start border-dark border-3 ps-3 py-2">
                    <i class="fa-solid fa-shield-halved fa-2x mb-3" aria-hidden="true"></i>
                    <h3 class="h5 fw-bold">Trasparenza</h3>
                    <p class="text-secondary mb-0">Schede dettagliate e informazioni commerciali per aiutarti a scegliere con consapevolezza.</p>
                </div>
            </div>
        </div>
    </section>

</x-layout>