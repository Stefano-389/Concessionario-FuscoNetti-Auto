<x-layout>
    <style>
        /* Restyling riservato alla homepage: nessuna regola globale. */
        .fn-home { --fn-gold: #ffd000; --fn-ink: #151515; }
        .fn-home .fn-kicker { font-size: .75rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
        .fn-home .fn-hero { background: var(--fn-ink); color: #fff; }
        .fn-home .fn-hero-grid { display: grid; grid-template-columns: minmax(0, .88fr) minmax(0, 1.12fr); align-items: center; gap: 1.5rem; padding-block: 2rem 4.5rem; }
        .fn-home .fn-hero-copy { min-width: 0; padding-block: 1.5rem; }
        .fn-home .fn-hero-title { font-size: clamp(2.15rem, 3.65vw, 3.65rem); line-height: 1.12; letter-spacing: -.035em; font-weight: 700; margin-bottom: 1.25rem; }
        .fn-home .fn-gold { color: var(--fn-gold); }
        .fn-home .fn-hero-text { color: #e5e5e5; max-width: 35rem; line-height: 1.7; }
        .fn-home .fn-btn-gold { background: var(--fn-gold); color: #151515; border: 1px solid var(--fn-gold); font-weight: 700; }
        .fn-home .fn-btn-gold:hover, .fn-home .fn-btn-gold:focus-visible { background: #ffe052; border-color: #ffe052; color: #151515; }
        .fn-home .fn-hero-media { min-width: 0; }
        @media (min-width: 1200px) {
            .fn-home .fn-hero-media { width: calc(100% + 32px); }
        }
        @media (min-width: 1440px) {
            .fn-home .fn-hero-media { width: calc(100% + 64px); }
        }
        .fn-home #autoCarousel { width: 100%; max-width: none; margin: 0; border-radius: .75rem; box-shadow: 0 16px 40px rgba(0,0,0,.24); }
        .fn-home #autoCarousel .carousel-item { aspect-ratio: 16 / 9; background: #151515; }
        .fn-home #autoCarousel .carousel-img { width: 100%; height: 100%; object-fit: contain; }
        .fn-home .fn-hero-points { display: flex; flex-wrap: wrap; gap: .75rem 1.2rem; color: #e5e5e5; font-size: .83rem; margin-top: 1.5rem; }
        .fn-home .fn-hero-points i { color: var(--fn-gold); margin-right: .4rem; }
        .fn-home .fn-trust { position: relative; margin-top: -2.35rem; z-index: 1; }
        .fn-home .fn-trust-grid { background: var(--fn-ink); color: #fff; border: 1px solid #464646; border-radius: .85rem; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); padding: 1.25rem .25rem; box-shadow: 0 8px 26px rgba(0,0,0,.13); }
        .fn-home .fn-trust-item { display: flex; align-items: center; gap: .85rem; padding: .5rem 1.25rem; min-width: 0; }
        .fn-home .fn-trust-item + .fn-trust-item { border-left: 1px solid #383838; }
        .fn-home .fn-trust-item i { color: var(--fn-gold); font-size: 1.65rem; flex-shrink: 0; }
        .fn-home .fn-trust-item strong { display: block; font-size: 1rem; }
        .fn-home .fn-trust-item span { display: block; font-size: .78rem; color: #d6d6d6; }
        .fn-home .fn-section-title { font-size: clamp(1.65rem, 2.4vw, 2.25rem); font-weight: 700; letter-spacing: -.025em; }
        .fn-home .fn-section-title::after { content: ''; display: block; width: 3rem; height: 3px; background: var(--fn-gold); margin-top: .65rem; }
        .fn-home .fn-featured-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 245px), 1fr)); gap: 1.25rem; }
        .fn-home .fn-featured-card { min-width: 0; width: 100%; max-width: 420px; justify-self: center; display: flex; flex-direction: column; border: 1px solid #e2e2e2; border-radius: .8rem; overflow: hidden; background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,.07); transition: transform .2s ease, box-shadow .2s ease; }
        .fn-home .fn-featured-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(0,0,0,.12); }
        .fn-home .fn-featured-photo { width: 100%; aspect-ratio: 4 / 3; object-fit: contain; display: block; background: #f0f0f0; }
        .fn-home .fn-featured-info { display: flex; flex-direction: column; flex: 1; padding: 1.15rem; overflow-wrap: anywhere; }
        .fn-home .fn-price { color: #202326; font-size: 1.35rem; font-weight: 700; white-space: nowrap; }
        .fn-home .fn-specs { display: flex; flex-wrap: wrap; gap: .5rem .85rem; font-size: .8rem; color: #4d4d4d; }
        .fn-home .fn-specs span { white-space: nowrap; }
        .fn-home .fn-benefit { height: 100%; padding: 1.15rem; border-left: 2px solid #d7d7d7; }
        .fn-home .fn-benefit i { font-size: 1.65rem; color: #202326; margin-bottom: .85rem; }
        .fn-home .fn-cta { background: var(--fn-ink); color: #fff; }
        .fn-home .fn-cta p { color: #e5e5e5; }
        .fn-home a:focus-visible, .fn-home button:focus-visible { outline: 2px solid #202326; outline-offset: 3px; }
        .fn-home .fn-hero a:focus-visible, .fn-home .fn-hero button:focus-visible, .fn-home .fn-cta a:focus-visible { outline-color: var(--fn-gold); }
        @media (max-width: 991.98px) {
            .fn-home .fn-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; padding-block: 1.25rem 3.5rem; }
            .fn-home .fn-hero-copy { padding-block: .5rem; }
            .fn-home .fn-hero-title { font-size: clamp(2rem, 5vw, 3rem); }
            .fn-home .fn-trust-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .fn-home .fn-trust-item:nth-child(3) { border-left: 0; }
            .fn-home .fn-trust-item:nth-child(n+3) { border-top: 1px solid #383838; }
        }
        @media (max-width: 575.98px) {
            .fn-home .fn-hero-grid { gap: .75rem; padding-bottom: 3rem; }
            .fn-home .fn-hero-title { font-size: 2rem; }
            .fn-home .fn-hero-points { gap: .5rem 1rem; }
            .fn-home .fn-trust-item { flex-direction: column; align-items: flex-start; gap: .4rem; padding: .8rem; }
            .fn-home .fn-trust-item i { font-size: 1.25rem; }
            .fn-home .fn-trust-item strong { font-size: .9rem; }
            .fn-home .fn-trust-item span { font-size: .75rem; }
        }
        @media (prefers-reduced-motion: reduce) { .fn-home .fn-featured-card { transition: none; } .fn-home .fn-featured-card:hover { transform: none; } }
    </style>

    <div class="fn-home">
        {{-- HERO: il carosello mantiene le immagini originali e il formato 16:9. --}}
        <section class="fn-hero" aria-labelledby="home-title">
            <div class="container fn-hero-grid">
                <div class="fn-hero-copy">
                    
                    <h1 id="home-title" class="fn-hero-title">Auto selezionate.<br>Informazioni chiare.<br><span class="fn-gold">La tua prossima auto.</span></h1>
                    <p class="fn-hero-text mb-4">Scopri il nostro catalogo multimarca e trova la vettura giusta per te, con il supporto diretto del nostro team.</p>
                    <div class="d-grid d-sm-flex flex-wrap gap-2">
                        <a href="{{ route('cars.index') }}" class="btn fn-btn-gold px-4 py-3"><i class="fa-solid fa-car me-2" aria-hidden="true"></i>Scopri le nostre auto</a>
                        <a href="https://www.google.com/maps/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light px-4 py-3"><i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>Dove Siamo</a>
                    </div>
                    <div class="fn-hero-points">
                        <span><i class="fa-solid fa-wallet" aria-hidden="true"></i>Finanziamenti</span>
                        <span><i class="fa-solid fa-handshake" aria-hidden="true"></i>Permute</span>
                        <span><i class="fa-solid fa-car" aria-hidden="true"></i>Test drive</span>
                    </div>
                </div>
                <div class="fn-hero-media">
                    <x-carousel />
                </div>
            </div>
        </section>

        {{-- INDICATORI: il numero deriva dal catalogo, non è un dato inventato. --}}
        <section class="container fn-trust" aria-label="I nostri punti di forza">
            <div class="fn-trust-grid">
                <div class="fn-trust-item"><i class="fa-solid fa-car" aria-hidden="true"></i><div><strong>{{ $publishedCount }}</strong><span>Auto pubblicate</span></div></div>
                <div class="fn-trust-item"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><div><strong>Multimarca</strong><span>Ampia scelta</span></div></div>
                <div class="fn-trust-item"><i class="fa-solid fa-comments" aria-hidden="true"></i><div><strong>Supporto diretto</strong><span>Consulenza commerciale</span></div></div>
                <div class="fn-trust-item"><i class="fa-solid fa-wallet" aria-hidden="true"></i><div><strong>Finanziamenti</strong><span>Soluzioni da valutare in sede</span></div></div>
            </div>
        </section>

        {{-- AUTOMOBILI IN EVIDENZA: solo auto pubblicate con copertina, massimo quattro. --}}
        <section class="container py-5" aria-labelledby="featured-title">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <p class="fn-kicker text-secondary mb-2">Le nostre proposte</p>
                    <h2 id="featured-title" class="fn-section-title mb-0">Auto in evidenza</h2>
                </div>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-dark px-3 py-2 align-self-start align-self-sm-center">Sfoglia tutto il catalogo <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i></a>
            </div>
            @if ($featuredCars->isEmpty())
                <div class="bg-white border rounded-3 p-4 text-center">
                    <p class="text-secondary mb-3">Non ci sono ancora automobili con fotografie in evidenza.</p>
                    <a href="{{ route('cars.index') }}" class="btn btn-dark">Consulta il catalogo</a>
                </div>
            @else
                <div class="fn-featured-grid">
                    @foreach ($featuredCars as $car)
                        <article class="fn-featured-card">
                            <a href="{{ route('cars.show', $car->id) }}" aria-label="Scopri {{ $car->brand }} {{ $car->model }}">
                                <img src="{{ route('cars.photo', [$car->id, 'cover']) }}" class="fn-featured-photo" loading="lazy" decoding="async" alt="{{ $car->brand }} {{ $car->model }}">
                            </a>
                            <div class="fn-featured-info">
                                <h3 class="h5 fw-bold mb-1">{{ $car->brand }} {{ $car->model }}</h3>
                                @if (filled($car->version))
                                    <p class="small text-secondary mb-2">{{ $car->version }}</p>
                                @endif
                                <p class="fn-price mb-3">{{ number_format($car->price, 0, ',', '.') }} €</p>
                                <div class="fn-specs border-top pt-3 mb-3">
                                    @if ($car->year)<span><i class="fa-solid fa-calendar me-1" aria-hidden="true"></i>{{ $car->year }}</span>@endif
                                    <span><i class="fa-solid fa-gauge me-1" aria-hidden="true"></i>{{ number_format($car->km, 0, ',', '.') }} km</span>
                                    @if (filled($car->fuel))<span><i class="fa-solid fa-gas-pump me-1" aria-hidden="true"></i>{{ $car->fuel }}</span>@endif
                                </div>
                                <a href="{{ route('cars.show', $car->id) }}" class="btn btn-dark w-100 mt-auto">Scopri di più <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- SERVIZI COMMERCIALI --}}
        <section class="fn-home-services bg-white border-top border-bottom py-5" aria-labelledby="home-services-title">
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
            <p class="fn-kicker text-secondary mb-2">Il nostro approccio</p>
            <h2 id="home-benefits-title" class="fn-section-title mb-4">Perché scegliere noi</h2>
            <div class="row g-3 g-lg-4">
                <div class="col-12 col-sm-6 col-lg-3"><div class="fn-benefit"><i class="fa-solid fa-wallet" aria-hidden="true"></i><h3 class="h5 fw-bold">Finanziamenti</h3><p class="text-secondary mb-0">Valuta direttamente in sede le soluzioni di finanziamento e le condizioni più adatte alle tue esigenze.</p></div></div>
                <div class="col-12 col-sm-6 col-lg-3"><div class="fn-benefit"><i class="fa-solid fa-car" aria-hidden="true"></i><h3 class="h5 fw-bold">Multimarca</h3><p class="text-secondary mb-0">Confronta marche, modelli e allestimenti nel catalogo delle automobili disponibili.</p></div></div>
                <div class="col-12 col-sm-6 col-lg-3"><div class="fn-benefit"><i class="fa-solid fa-comments" aria-hidden="true"></i><h3 class="h5 fw-bold">Consulenza</h3><p class="text-secondary mb-0">Un dialogo diretto con il reparto commerciale per approfondire le proposte che ti interessano.</p></div></div>
                <div class="col-12 col-sm-6 col-lg-3"><div class="fn-benefit"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><h3 class="h5 fw-bold">Trasparenza</h3><p class="text-secondary mb-0">Schede dettagliate e informazioni commerciali per aiutarti a scegliere con consapevolezza.</p></div></div>
            </div>
        </section>

        {{-- CHIUSURA COMMERCIALE --}}
        <section class="fn-cta py-5" aria-labelledby="home-cta-title">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-12 col-lg-7">
                        <h2 id="home-cta-title" class="h2 fw-bold mb-3">Hai trovato <span class="fn-gold">l’auto giusta?</span></h2>
                        <p class="mb-0">Contattaci per maggiori informazioni, disponibilità, permuta o test drive.</p>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="d-grid d-sm-flex flex-wrap justify-content-lg-end gap-2">
                            <a href="mailto:commerciale@fusconettisrl.it" class="btn fn-btn-gold px-4 py-3"><i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Contattaci</a>
                            <a href="{{ route('cars.index') }}" class="btn btn-outline-light px-4 py-3">Sfoglia il catalogo</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-layout>