    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-about">
                    <a href="{{ url('/') }}" wire:navigate class="logo footer-logo">
                        BHEZ<span>PRO</span><span class="logo-dot">.</span>
                    </a>
                    <p>Des idées ambitieuses. Des solutions digitales. Nous concevons des sites et des applications
                        adaptés à vos besoins.</p>
                    <div class="footer-socials">
                        <a href="#" aria-label="LinkedIn">in</a>
                        <a href="#" aria-label="GitHub">GH</a>
                        <a href="#" aria-label="Facebook">fb</a>
                    </div>
                </div>

                <nav class="footer-column" aria-label="Navigation du pied de page">
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="{{ url('/') }}" wire:navigate>Accueil</a></li>
                        <li><a href="{{ url('/a-propos') }}" wire:navigate>À propos</a></li>
                        <li><a href="{{ url('/realisations') }}" wire:navigate>Portfolio</a></li>
                        <li><a href="{{ url('/expertise') }}" wire:navigate>Expertise</a></li>
                        <li><a href="{{ url('/temoignages') }}" wire:navigate>Témoignages</a></li>
                        <li><a href="{{ url('/faq') }}" wire:navigate>FAQ</a></li>
                        <li><a href="{{ url('/contact') }}" wire:navigate>Contact</a></li>
                    </ul>
                </nav>

                <div class="footer-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="{{ url('/services') }}" wire:navigate>Développement web</a></li>
                        <li><a href="{{ url('/services') }}" wire:navigate>Applications mobiles</a></li>
                        <li><a href="{{ url('/services') }}" wire:navigate>Design UI/UX</a></li>
                        <li><a href="{{ url('/services') }}" wire:navigate>Identité visuelle</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>Contact</h3>
                    <address>
                        <ul>
                            <li><a href="mailto:contact@bhezpro.com">contact@bhezpro.com</a></li>
                            <li><a href="tel:+245967373735">+245 967 373 735</a></li>
                            <li>Kinshasa, RDC</li>
                        </ul>
                    </address>
                    <a href="{{ url('/devis') }}" wire:navigate class="footer-cta">Demander un devis ↗</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} BHEZPRO. Tous droits réservés.</span>
                <span>Conçu avec passion et technologie.</span>
            </div>
        </div>
    </footer>

    <button type="button" class="back-to-top" id="backToTop" aria-label="Retour en haut">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
    </button>
