<style>
    .fn-footer {
        background: #202326;
        color: #e4e6e8;
        font-size: .875rem;
        line-height: 1.55;
        padding: 2rem 0 1rem;
    }
    .fn-footer .fn-footer-inner {
        width: min(100% - 3rem, 1440px);
        margin-inline: auto;
    }
    .fn-footer .fn-footer-grid {
        display: grid;
        grid-template-columns: 1.05fr 1fr 1.18fr .9fr 1.06fr;
        gap: clamp(1.25rem, 2vw, 2.25rem);
        align-items: start;
    }
    .fn-footer .fn-footer-grid > section { min-width: 0; }
    .fn-footer h2, .fn-footer h3, .fn-footer p { margin: 0; }
    .fn-footer .fn-heading {
        color: #fff;
        font-size: .95rem;
        font-weight: 600;
        margin-bottom: .65rem;
    }
    .fn-footer .fn-subheading {
        color: #fff;
        font-size: .875rem;
        font-weight: 600;
        margin-bottom: .2rem;
    }
    .fn-footer .fn-muted { color: #bfc3c7; }
    .fn-footer .fn-contact + .fn-contact { margin-top: .85rem; }
    .fn-footer a {
        color: #e4e6e8;
        text-decoration: none;
        overflow-wrap: anywhere;
    }
    .fn-footer a:hover, .fn-footer a:focus-visible {
        color: #fff;
        text-decoration: underline;
    }
    .fn-footer .fn-contact a {
        display: block;
        line-height: 1.55;
    }
    .fn-footer .fn-contact i { width: 1.25rem; color: #bfc3c7; }
    .fn-footer .fn-brand { display: flex; align-items: center; gap: .75rem; }
    .fn-footer .fn-brand img { width: 52px; height: auto; border-radius: 6px; flex-shrink: 0; }
    .fn-footer .fn-brand .fn-heading { margin-bottom: 0; }
    .fn-footer .fn-social { display: flex; gap: .5rem; margin-top: .9rem; }
    .fn-footer .fn-social > a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 1px solid #575d62;
        border-radius: 6px;
        color: #bfc3c7;
    }
    .fn-footer .fn-autoscout-label { margin-top: 1rem; margin-bottom: .35rem; font-size: .78rem; }
    .fn-footer a.fn-autoscout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .65rem;
        width: 100%;
        max-width: 260px;
        min-height: 44px;
        padding: .6rem .85rem;
        border-radius: 6px;
        background: #ffc107;
        color: #17191b;
        font-size: .95rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: background-color .18s ease;
    }
    .fn-footer a.fn-autoscout:hover,
    .fn-footer a.fn-autoscout:focus-visible { background: #ffda44; color: #17191b; text-decoration: none; }
    .fn-footer a:focus-visible { outline: 2px solid #ffc107; outline-offset: 3px; }
    .fn-footer .fn-company-details { margin: 0; font-size: .84rem; }
    .fn-footer .fn-company-details > div + div { margin-top: .35rem; }
    .fn-footer .fn-company-details dt { display: inline; font-weight: 600; color: #e4e6e8; }
    .fn-footer .fn-company-details dd { display: inline; margin: 0; color: #bfc3c7; overflow-wrap: anywhere; }
    .fn-footer .fn-company-details .fn-company-address dd { display: block; }

    /* Le tendine sono attive soltanto su smartphone. */
    .fn-footer .fn-mobile-toggle { display: none; }
    .fn-footer .fn-hours { margin-top: .6rem; }
    .fn-footer .fn-legal {
        border-top: 1px solid #484d52;
        margin-top: 1.35rem;
        padding-top: .85rem;
        font-size: .75rem;
    }
    .fn-footer .fn-copyright {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .3rem 1rem;
        margin-top: 0;
        align-items: center;
    }
    @media (max-width: 1279px) {
        .fn-footer .fn-footer-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 899px) {
        .fn-footer .fn-footer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .fn-footer { padding-top: 1.5rem; }
        .fn-footer .fn-footer-inner { width: calc(100% - 2rem); }
        .fn-footer .fn-footer-grid { grid-template-columns: minmax(0, 1fr); gap: 0; }
        .fn-footer .fn-footer-grid > section:first-child { padding-bottom: 1.25rem; }
        .fn-footer .fn-footer-panel { border-top: 1px solid #484d52; }
        .fn-footer .fn-footer-panel .fn-heading { margin: 0; }
        .fn-footer .fn-footer-panel .fn-heading-label { display: block; padding: .8rem 0; }
        .fn-footer .fn-footer-panel .fn-panel-content { padding-bottom: 1rem; }
        .fn-footer.fn-toggles-ready .fn-footer-panel .fn-heading-label { display: none; }
        .fn-footer.fn-toggles-ready .fn-mobile-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            width: 100%;
            min-height: 48px;
            padding: .8rem 0;
            border: 0;
            background: transparent;
            color: #fff;
            font: inherit;
            text-align: left;
            cursor: pointer;
        }
        .fn-footer .fn-mobile-toggle:focus-visible { outline: 2px solid #ffc107; outline-offset: -2px; }
        .fn-footer .fn-mobile-toggle i { color: #bfc3c7; transition: transform .18s ease; }
        .fn-footer .fn-mobile-toggle[aria-expanded="true"] i { transform: rotate(180deg); }
        .fn-footer.fn-toggles-ready .fn-footer-panel:not(.fn-open) .fn-panel-content { display: none; }
        .fn-footer .fn-legal { margin-top: 0; }
        .fn-footer .fn-copyright { flex-direction: column; text-align: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .fn-footer .fn-mobile-toggle i { transition: none; }
    }
</style>

<footer class="fn-footer" aria-label="Informazioni e contatti aziendali">
    <div class="fn-footer-inner">
        <div class="fn-footer-grid">

            {{-- IDENTITÀ AZIENDALE E SOCIAL --}}
            <section aria-label="FuscoNetti Auto">
                <div class="fn-brand">
                    <img src="{{ asset('media/logo.webp') }}" alt="Logo FuscoNetti Auto">
                    <div>
                        <h2 class="fn-heading">FuscoNetti Auto Srl</h2>
                        <p class="fn-muted">Automotive &amp; Mobility</p>
                    </div>
                </div>
                {{-- Collegamenti generici: sostituire con i profili aziendali prima della pubblicazione --}}
                <div class="fn-social" aria-label="Social network">
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook (nuova scheda)"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram (nuova scheda)"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a>
                    <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube (nuova scheda)"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a>
                </div>
                <p class="fn-autoscout-label fn-muted">Le nostre auto anche su</p>
                <a class="fn-autoscout" href="https://www.autoscout24.it/" target="_blank" rel="noopener noreferrer">
                    AutoScout24 <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </a>
            </section>

            {{-- RECAPITI DIMOSTRATIVI: sostituire con quelli aziendali verificati --}}
            <section class="fn-footer-panel" aria-labelledby="fn-contact-title">
                <h2 id="fn-contact-title" class="fn-heading">
                    <span class="fn-heading-label">Contatti</span>
                    <button type="button" class="fn-mobile-toggle" aria-expanded="false" aria-controls="fn-contact-content">
                        <span>Contatti</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </h2>
                <div id="fn-contact-content" class="fn-panel-content">
                    <div class="fn-contact">
                        <h3 class="fn-subheading">Informazioni generali</h3>
                        <a href="tel:+390110000001"><i class="fa-solid fa-phone" aria-hidden="true"></i>+39 011 000 0001</a>
                        <a href="mailto:info@fusconettisrl.it"><i class="fa-solid fa-envelope" aria-hidden="true"></i>info@fusconettisrl.it</a>
                    </div>
                    <div class="fn-contact">
                        <h3 class="fn-subheading">Reparto commerciale</h3>
                        <a href="tel:+390110000002"><i class="fa-solid fa-phone" aria-hidden="true"></i>+39 011 000 0002</a>
                        <a href="mailto:commerciale@fusconettisrl.it"><i class="fa-solid fa-envelope" aria-hidden="true"></i>commerciale@fusconettisrl.it</a>
                    </div>
                </div>
            </section>

            <section class="fn-footer-panel" aria-labelledby="fn-office-title">
                <h2 id="fn-office-title" class="fn-heading">
                    <span class="fn-heading-label">Uffici e candidature</span>
                    <button type="button" class="fn-mobile-toggle" aria-expanded="false" aria-controls="fn-office-content">
                        <span>Uffici e candidature</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </h2>
                <div id="fn-office-content" class="fn-panel-content">
                    <div class="fn-contact">
                        <h3 class="fn-subheading">Amministrazione</h3>
                        <a href="tel:+390110000003"><i class="fa-solid fa-phone" aria-hidden="true"></i>+39 011 000 0003</a>
                        <a href="mailto:amministrazione@fusconettisrl.it"><i class="fa-solid fa-envelope" aria-hidden="true"></i>amministrazione@fusconettisrl.it</a>
                    </div>
                    <div class="fn-contact">
                        <h3 class="fn-subheading">Lavora con noi</h3>
                        <p class="fn-muted">Invia il tuo curriculum</p>
                        <a href="mailto:curriculum@fusconettisrl.it"><i class="fa-solid fa-envelope" aria-hidden="true"></i>curriculum@fusconettisrl.it</a>
                    </div>
                </div>
            </section>

            <section class="fn-footer-panel" aria-labelledby="fn-location-title">
                <h2 id="fn-location-title" class="fn-heading">
                    <span class="fn-heading-label">Sede e orari</span>
                    <button type="button" class="fn-mobile-toggle" aria-expanded="false" aria-controls="fn-location-content">
                        <span>Sede e orari</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </h2>
                <div id="fn-location-content" class="fn-panel-content">
                    <p>Via Roma, 42</p>
                    <p>10121 Torino (TO)</p>
                    <a class="d-inline-block mt-1" href="https://www.google.com/maps/" target="_blank" rel="noopener noreferrer"
                       aria-label="Dove Siamo (nuova scheda)">
                        <i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i>Dove Siamo
                    </a>
                    <div class="fn-hours">
                        <h3 class="fn-subheading">Vendita e showroom</h3>
                        <p>Lun - Ven: 9:00 - 19:00</p>
                        <p>Sabato: 9:30 - 18:30</p>
                        <p>Domenica: Chiuso</p>
                    </div>
                    <div class="fn-hours">
                        <h3 class="fn-subheading">Amministrazione</h3>
                        <p>Lun - Ven: 9:00 - 12:00</p>
                        <p>Sab - Dom: Chiuso</p>
                    </div>
                </div>
            </section>

            {{-- DATI SOCIETARI --}}
            <section class="fn-footer-panel" aria-labelledby="fn-company-title">
                <h2 id="fn-company-title" class="fn-heading">
                    <span class="fn-heading-label">Dati societari</span>
                    <button type="button" class="fn-mobile-toggle" aria-expanded="false" aria-controls="fn-company-content">
                        <span>Dati societari</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </h2>
                <div id="fn-company-content" class="fn-panel-content">
                    <p class="fn-subheading">FuscoNetti Auto Srl</p>
                    <dl class="fn-company-details">
                        <div class="fn-company-address">
                            <dt>Sede legale</dt>
                            <dd>Via Roma, 42<br>10121 Torino (TO)</dd>
                        </div>
                        <div><dt>C.F. / P. IVA:</dt> <dd>12345670019</dd></div>
                        <div><dt>Registro imprese:</dt> <dd>N. 12345670019</dd></div>
                        <div><dt>REA:</dt> <dd>TO - 1234567</dd></div>
                    </dl>
                </div>
            </section>
        </div>

        {{-- COPYRIGHT --}}
        <div class="fn-legal fn-muted">
            <div class="fn-copyright">
                <p>&copy; {{ date('Y') }} FuscoNetti Auto Srl. Tutti i diritti riservati.</p>
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <span aria-hidden="true">|</span>
                    <a href="{{ route('privacy') }}#cookie-policy">Cookie Policy</a>
                </div>
                
                <p>Designed &amp; Developed by <strong>Stefano Minetti</strong></p>
            </div>
        </div>
    </div>
</footer>

<script>
    // Su mobile si apre solo la sezione selezionata. Su desktop resta tutto visibile.
    (() => {
        const footer = document.currentScript.previousElementSibling;
        if (!footer || !footer.classList.contains('fn-footer')) return;

        const panels = footer.querySelectorAll('.fn-footer-panel');

        panels.forEach(panel => {
            const button = panel.querySelector('.fn-mobile-toggle');

            button.addEventListener('click', () => {
                const wasOpen = panel.classList.contains('fn-open');

                panels.forEach(item => {
                    item.classList.remove('fn-open');
                    item.querySelector('.fn-mobile-toggle').setAttribute('aria-expanded', 'false');
                });

                if (!wasOpen) {
                    panel.classList.add('fn-open');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });

        footer.classList.add('fn-toggles-ready');
    })();
</script>