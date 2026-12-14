<x-layout>

    {{-- INTESTAZIONE --}}
    <section class="container py-5" aria-labelledby="faq-title">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">
                <div class="text-center mb-5">
                    <p class="text-secondary text-uppercase small fw-semibold mb-3" style="letter-spacing: .15em;">
                        FuscoNetti Auto Srl | Automotive &amp; Mobility
                    </p>
                    <h1 id="faq-title" class="display-5 fw-bold mb-3">Domande frequenti</h1>
                    <p class="lead text-secondary mb-0">Informazioni utili per orientarti nella scelta della tua prossima automobile.</p>
                </div>

                {{-- DOMANDE E RISPOSTE --}}
                @php
                    $faqs = [
                        [
                            'question' => 'Come posso ricevere informazioni su una vettura?',
                            'answer' => "Puoi utilizzare i recapiti presenti nell'annuncio oppure contattare direttamente il reparto commerciale.",
                        ],
                        [
                            'question' => 'È possibile prenotare una prova su strada?',
                            'answer' => 'Contatta il reparto commerciale per verificare la disponibilità e concordare un appuntamento.',
                        ],
                        [
                            'question' => 'Posso dare in permuta la mia automobile?',
                            'answer' => 'Contatta il nostro reparto commerciale per valutare la tua vettura.',
                        ],
                        [
                            'question' => 'È possibile acquistare tramite finanziamento?',
                            'answer' => 'Sì, offriamo soluzioni di finanziamento personalizzate direttamente in sede. Il nostro team è a tua disposizione in concessionaria per valutare insieme il piano più adatto alle tue esigenze e illustrarti tutte le condizioni disponibili.',
                        ],
                        [
                            'question' => 'Le automobili sono coperte da garanzia?',
                            'answer' => 'Consulta le informazioni riportate nella scheda della singola vettura e contatta il venditore per chiarire le condizioni di garanzia applicabili.',
                        ],
                        [
                            'question' => 'Come posso raggiungere la concessionaria?',
                            'answer' => 'Trovi indirizzo e orari di apertura nella sezione Sede e orari del sito. Puoi anche utilizzare il collegamento Dove Siamo.',
                        ],
                    ];
                @endphp

                <div class="accordion shadow-sm rounded-3 overflow-hidden" id="faqAccordion"
                     style="--bs-accordion-active-color: #212529; --bs-accordion-active-bg: #f0f1f2; --bs-accordion-btn-focus-box-shadow: inset 0 0 0 2px #6c757d; --bs-accordion-btn-active-icon: var(--bs-accordion-btn-icon);">
                    @foreach ($faqs as $index => $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading{{ $index }}">
                                <button class="accordion-button collapsed fw-semibold py-3" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faqAnswer{{ $index }}"
                                        aria-expanded="false" aria-controls="faqAnswer{{ $index }}">
                                    {{ $faq['question'] }}
                                </button>
                            </h2>
                            <div id="faqAnswer{{ $index }}" class="accordion-collapse collapse"
                                 aria-labelledby="faqHeading{{ $index }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    <p class="mb-0">{{ $faq['answer'] }}</p>
                                    @if ($loop->last)
                                        <a href="https://www.google.com/maps/" target="_blank" rel="noopener noreferrer"
                                           class="btn btn-outline-dark mt-3" aria-label="Dove Siamo (nuova scheda)">
                                            <i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>Dove Siamo
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- CONTATTI DIRETTI --}}
                <div class="bg-dark text-white rounded-3 p-4 p-lg-5 mt-5">
                    <h2 class="h4 fw-bold mb-3">Hai altre domande?</h2>
                    <p class="text-white-50 mb-4">Il nostro reparto commerciale è a tua disposizione per maggiori informazioni.</p>
                    <div class="d-grid d-sm-flex gap-2 flex-wrap">
                        <a href="mailto:commerciale@fusconettisrl.it" class="btn btn-outline-light px-4 py-2">
                            <i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>Contattaci
                        </a>
                        <a href="{{ route('cars.index') }}" class="btn btn-light px-4 py-2">
                            Scopri le nostre automobili <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>