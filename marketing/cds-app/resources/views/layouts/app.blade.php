@php
    $contact = $content['contact'] ?? [];
    $studioPhone = $contact['phone'] ?? '+91 96987 53213';
    $phoneRaw = $contact['phoneRaw'] ?? '+919698753213';
    $whatsappNum = $contact['whatsappNumber'] ?? '919698753213';
    $studioEmail = $contact['email'] ?? 'crayoladesignstudio@gmail.com';
    $studioCities = $contact['cities'] ?? 'Bangalore · Trichy';
    $studioHours = $contact['hours'] ?? 'Mon – Sat: 9:00 AM – 8:00 PM IST';
    $instagramUrl = $contact['instagramUrl'] ?? 'https://www.instagram.com/crayola_design_studio/';
    $isHome = request()->routeIs('home');
    $isStagingOrLocal = ! app()->environment('production');
    $metaTitle = $pageTitle ?? 'Crayola Design Studio | Architectural Visualization';
    $metaDescription = $pageDescription ?? 'Crayola Design Studio — Bespoke architecture, interior design, and photorealistic 3D visualization across Bangalore and Trichy.';
    $canonicalPath = $isHome ? '/' : '/' . ltrim(request()->path(), '/');
    $canonicalUrl = 'https://crayoladesignstudio.com' . $canonicalPath;
    $ogImage = 'https://crayoladesignstudio.com/og-preview.jpg';
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($isStagingOrLocal)
        <!-- NON-PRODUCTION: Search indexing permanently disabled -->
        <meta name="robots" content="noindex, nofollow, noarchive, nosnippet" />
        <meta name="googlebot" content="noindex, nofollow" />
    @endif
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="Crayola Design Studio">
    <meta name="theme-color" content="#0e0e0e">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="ard" href="/.well-known/ard.json" type="application/json">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Crayola Design Studio">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Self-Hosted Critical Font & Brand Preloads (Zero External Calls) -->
    <link rel="preload" href="/fonts/inter-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/space-grotesk-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/space-mono-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/space-mono-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ $isHome ? '/logo.webp' : '/logo-dark.webp' }}" as="image" type="image/webp" fetchpriority="high">
    @stack('head')

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" href="/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="stylesheet" href="/css/cds-portfolio.css">
    <link rel="stylesheet" href="/css/cds-enhancements.css">
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>

    @if (! $isStagingOrLocal)
        <!-- Schema.org Interconnected Entity Knowledge Graph (Production Only) -->
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@graph": [
            {
              "@@type": ["LocalBusiness", "ProfessionalService"],
              "@@id": "https://crayoladesignstudio.com/#business",
              "name": "Crayola Design Studio",
              "url": "https://crayoladesignstudio.com/",
              "logo": "https://crayoladesignstudio.com/logo.png",
              "image": "https://crayoladesignstudio.com/og-preview.jpg",
              "description": "Premier architectural visualization studio, luxury residential and commercial interior design, and interactive 3D virtual walkthroughs across Bangalore and Trichy.",
              "telephone": "+919698753213",
              "email": "crayoladesignstudio@gmail.com",
              "sameAs": [
                "https://www.instagram.com/crayola_design_studio/",
                "https://wa.me/919698753213",
                "https://maps.app.goo.gl/zmPooNU9JzCFq8js6"
              ],
              "address": [
                {
                  "@@type": "PostalAddress",
                  "@@id": "https://crayoladesignstudio.com/#address-bangalore",
                  "streetAddress": "Hustlehub Tech Park, 36/5, Somasundarapalya, 27th Main Rd, Sector 2, HSR Layout",
                  "addressLocality": "Bengaluru",
                  "addressRegion": "Karnataka",
                  "postalCode": "560102",
                  "addressCountry": "IN"
                },
                {
                  "@@type": "PostalAddress",
                  "@@id": "https://crayoladesignstudio.com/#address-trichy",
                  "streetAddress": "No. 10/D2, Radha Krishnan Colony 5th Cross, Sasdri Road, Tennur",
                  "addressLocality": "Tiruchirappalli",
                  "addressRegion": "Tamil Nadu",
                  "postalCode": "620017",
                  "addressCountry": "IN"
                }
              ],
              "founder": {
                "@@type": "Person",
                "@@id": "https://crayoladesignstudio.com/#founder",
                "name": "CharNithi",
                "jobTitle": "Principal Architect & Visualization Director",
                "worksFor": { "@@id": "https://crayoladesignstudio.com/#business" }
              },
              "areaServed": [
                { "@@type": "City", "name": "Bangalore" },
                { "@@type": "City", "name": "Tiruchirappalli" },
                { "@@type": "City", "name": "Chennai" },
                { "@@type": "Country", "name": "India" }
              ]
            },
            {
              "@@type": "WebSite",
              "@@id": "https://crayoladesignstudio.com/#website",
              "url": "https://crayoladesignstudio.com/",
              "name": "Crayola Design Studio",
              "publisher": { "@@id": "https://crayoladesignstudio.com/#business" }
            },
            {
              "@@type": "WebPage",
              "@@id": "{{ $canonicalUrl }}#webpage",
              "url": "{{ $canonicalUrl }}",
              "name": "{{ addslashes($metaTitle) }}",
              "description": "{{ addslashes($metaDescription) }}",
              "isPartOf": { "@@id": "https://crayoladesignstudio.com/#website" },
              "about": { "@@id": "https://crayoladesignstudio.com/#business" }
            }
          ]
        }
        </script>
    @endif
</head>
<body x-data="{
    scrollProgress: 0,
    isScrolled: false,
    mobileMenuOpen: false,
    isSolidHeader: {{ $isHome ? 'false' : 'true' }},
    updateScroll() {
        const st = window.scrollY;
        this.isScrolled = st > 20;
        const dh = document.documentElement.scrollHeight - window.innerHeight;
        this.scrollProgress = dh > 0 ? (st / dh) * 100 : 0;
    },
    toggleMobile() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
        document.body.style.overflow = this.mobileMenuOpen ? 'hidden' : '';
        if (this.mobileMenuOpen) {
            this.$nextTick(() => this.$refs.mobileFirstLink?.focus());
        } else {
            this.$refs.mobileToggle?.focus();
        }
    },
    closeMobile() {
        if (!this.mobileMenuOpen) return;
        this.mobileMenuOpen = false;
        document.body.style.overflow = '';
        this.$refs.mobileToggle?.focus();
    }
}" @scroll.window.passive="updateScroll()" @keydown.escape.window="closeMobile()">

    <a href="#main-content" class="skip-link">Skip to main content</a>

    {{-- Scroll Progress Bar --}}
    <div id="progress-bar" :style="'width:' + scrollProgress + '%'" aria-hidden="true"></div>

    {{-- Header --}}
    <header class="site-header" :class="{ 'solid': isSolidHeader, 'scrolled': isScrolled }" id="site-header">
        <div class="logo">
            <a href="{{ route('home') }}" @click="closeMobile()">
                <img :src="(isSolidHeader || isScrolled) ? '/logo-dark.webp' : '/logo.webp'" src="{{ $isHome ? '/logo.webp' : '/logo-dark.webp' }}" alt="Crayola Design Studio" width="204" height="144" fetchpriority="high">
            </a>
        </div>

        {{-- Desktop Navigation --}}
        <nav class="nav-links desktop-nav" aria-label="Primary Navigation">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio', 'project') ? 'active' : '' }}">Work</a>
            <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>

            <a
                href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode('Hello Crayola Design Studio, I would like to consult with your lead architect regarding our upcoming project.') }}"
                target="_blank"
                rel="noreferrer"
                class="header-wa-btn"
                title="Chat directly on WhatsApp with our design team"
            >
                <span class="header-wa-pulse" aria-hidden="true"></span>
                <svg class="header-wa-svg" viewBox="0 0 32 32" width="14" height="14" fill="currentColor" aria-hidden="true">
                    <path d="M16 2.5C8.544 2.5 2.5 8.544 2.5 16c0 2.666.776 5.15 2.115 7.24L3 29.5l6.45-1.583A13.43 13.43 0 0 0 16 29.5c7.456 0 13.5-6.044 13.5-13.5S23.456 2.5 16 2.5zm0 24.717c-2.31 0-4.475-.688-6.287-1.874l-.45-.296-3.83.94 1.03-3.69-.297-.473A11.168 11.168 0 0 1 4.783 16C4.783 9.815 9.815 4.783 16 4.783S27.217 9.815 27.217 16 22.185 27.217 16 27.217zm7.42-8.995c-.407-.203-2.408-1.188-2.78-1.324-.373-.135-.644-.203-.915.204-.271.407-1.05 1.323-1.288 1.595-.237.271-.475.305-.882.102-.407-.204-1.718-.633-3.272-2.02-1.21-1.078-2.026-2.41-2.264-2.817-.237-.407-.025-.627.178-.83.183-.183.407-.475.61-.712.204-.237.272-.407.408-.678.135-.271.068-.509-.034-.712-.102-.204-.916-2.205-1.255-3.02-.33-.794-.666-.686-.915-.698l-.78-.014c-.271 0-.712.102-1.085.509-.373.407-1.424 1.39-1.424 3.391s1.458 3.934 1.662 4.205c.203.271 2.87 4.382 6.953 6.146.971.42 1.73.67 2.321.859.976.31 1.864.266 2.566.162.783-.117 2.408-.984 2.747-1.933.34-.95.34-1.764.238-1.933-.102-.17-.373-.271-.78-.475z"/>
                </svg>
                <span>WhatsApp</span>
            </a>
        </nav>

        {{-- Mobile Hamburger Toggle --}}
        <button
            type="button"
            x-ref="mobileToggle"
            class="mobile-menu-btn"
            :class="{ 'open': mobileMenuOpen }"
            @click="toggleMobile()"
            :aria-label="mobileMenuOpen ? 'Close menu' : 'Open navigation menu'"
            :aria-expanded="mobileMenuOpen"
        >
            <span class="hamburger-line line-1" aria-hidden="true"></span>
            <span class="hamburger-line line-2" aria-hidden="true"></span>
        </button>
    </header>

    {{-- Full-Screen Mobile Navigation Drawer --}}
    <div class="mobile-nav-drawer" :class="{ 'open': mobileMenuOpen }" :aria-hidden="!mobileMenuOpen" :inert="!mobileMenuOpen">
        <div class="mobile-nav-backdrop" @click="closeMobile()"></div>
        <div class="mobile-nav-content">
            <div class="mobile-nav-top">
                <span class="mobile-brand-tag">CRAYOLA DESIGN STUDIO</span>
                <span class="mobile-cities-tag">{{ $studioCities }}</span>
            </div>

            <nav class="mobile-nav-links" aria-label="Mobile Navigation">
                <a x-ref="mobileFirstLink" href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" @click="closeMobile()">
                    <span class="nav-idx" aria-hidden="true">01</span><span class="nav-name">Home</span>
                </a>
                <a href="{{ route('portfolio') }}" class="{{ request()->routeIs('portfolio', 'project') ? 'active' : '' }}" @click="closeMobile()">
                    <span class="nav-idx" aria-hidden="true">02</span><span class="nav-name">Work</span>
                </a>
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}" @click="closeMobile()">
                    <span class="nav-idx" aria-hidden="true">03</span><span class="nav-name">Services</span>
                </a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}" @click="closeMobile()">
                    <span class="nav-idx" aria-hidden="true">04</span><span class="nav-name">About</span>
                </a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}" @click="closeMobile()">
                    <span class="nav-idx" aria-hidden="true">05</span><span class="nav-name">Contact</span>
                </a>
            </nav>

            <div class="mobile-drawer-cta">
                <a
                    href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode('Hello Crayola Design Studio, I would like to consult with your lead architect regarding our project.') }}"
                    target="_blank"
                    rel="noreferrer"
                    class="mobile-drawer-wa-btn"
                    @click="closeMobile()"
                >
                    <span>Chat on WhatsApp ({{ $studioPhone }})</span>
                </a>
            </div>

            <div class="mobile-nav-footer">
                <div class="mobile-nav-contact">
                    <span class="footer-label">DIRECT INQUIRIES</span>
                    <a href="tel:{{ $phoneRaw }}" class="mobile-contact-line"><span aria-hidden="true">📞 </span>{{ $studioPhone }}</a>
                    <a href="mailto:{{ $studioEmail }}" class="mobile-contact-line"><span aria-hidden="true">✉ </span>{{ $studioEmail }}</a>
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noreferrer" class="mobile-insta-link">@crayola_design_studio ↗</a>
                </div>
                <p class="mobile-tagline">Architectural &amp; Interior Design · South India</p>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="site-footer">
        <div class="footer-main-row">
            <div class="footer-logo">
                <a href="{{ route('home') }}">
                    <img src="/logo.webp" alt="Crayola Design Studio" width="204" height="144" loading="lazy" decoding="async">
                </a>
            </div>

            <div class="footer-contact-block">
                <span class="footer-contact-title">DIRECT INQUIRIES</span>
                <a href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode('Hello Crayola Design Studio, I would like to inquire about your architectural design services.') }}" target="_blank" rel="noreferrer" class="footer-wa-link">
                    <span class="footer-wa-dot" aria-hidden="true"></span>
                    <span>WhatsApp: {{ $studioPhone }}</span>
                </a>
                <a href="mailto:{{ $studioEmail }}" class="footer-email-link">{{ $studioEmail }}</a>
            </div>

            <nav class="footer-links" aria-label="Footer Navigation">
                <a href="{{ route('portfolio') }}">Work</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="https://wa.me/{{ $whatsappNum }}" target="_blank" rel="noreferrer">WhatsApp ↗</a>
                <a href="{{ $instagramUrl }}" target="_blank" rel="noreferrer">Instagram ↗</a>
            </nav>
        </div>

        <div class="footer-offices-row">
            <div class="footer-office-col">
                <span class="footer-office-badge">TRICHY STUDIO</span>
                <p class="footer-office-desc">No. 10/D2, Radha Krishnan Colony 5th Cross, Sasdri Road, Tennur, Trichy - 620017</p>
                <a href="https://www.google.com/maps/search/?api=1&query=No.+10%2FD2%2C+Radha+Krishnan+Colony+5th+Cross%2C+Sasdri+Road%2C+Tennur%2C+Trichy+-+620017" target="_blank" rel="noreferrer" class="footer-maps-link">Get Directions ↗</a>
            </div>
            <div class="footer-office-col">
                <span class="footer-office-badge">BANGALORE STUDIO</span>
                <p class="footer-office-name">Hustlehub Tech Park</p>
                <p class="footer-office-desc">36/5, Somasundarapalya, 27th Main Rd, Sector 2, HSR Layout, Bengaluru - 560102</p>
                <a href="https://maps.app.goo.gl/zmPooNU9JzCFq8js6" target="_blank" rel="noreferrer" class="footer-maps-link">Get Directions ↗</a>
            </div>
        </div>

        <div class="footer-bottom-row">
            <p class="footer-copyright">© 2026 Crayola Design Studio · {{ $studioCities }}</p>
            <p class="footer-crafted">
                Crafted by <a href="https://charnithi.com" target="_blank" rel="noopener noreferrer">Charnithi Software</a> · <a href="https://productions.charnithi.com/case-studies/spatial-interactive-ui" target="_blank" rel="noopener noreferrer">Spatial UI Case Study</a>
            </p>
        </div>
    </footer>

    {{-- Global Floating WhatsApp Concierge Desk (Alpine.js) --}}
    <div
        class="cds-wa-container"
        aria-label="WhatsApp Concierge Desk"
        x-data="{
            open: false,
            selectedService: 'Luxury Villa & Architecture',
            city: 'Bangalore',
            notes: '',
            starters: [
                { id: 'villa', label: 'Luxury Villa & Elevation', icon: '🏛️', service: 'Luxury Villa & Architecture' },
                { id: 'interior', label: 'Interior Styling & Fitout', icon: '🛋️', service: 'Interior Design & Styling' },
                { id: 'walkthrough', label: '3D ArchViz & Walkthrough', icon: '🎥', service: '3D ArchViz & Walkthrough' },
                { id: 'planning', label: '2D Plans & Approvals', icon: '📐', service: '2D Architectural Drawings & Statutory Approvals' }
            ],
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.$nextTick(() => this.$refs.waClose?.focus());
                } else {
                    this.$refs.waToggle?.focus();
                }
            },
            close() {
                if (!this.open) return;
                this.open = false;
                this.$refs.waToggle?.focus();
            },
            launch() {
                const lines = [
                    '*Inquiry for Crayola Design Studio*',
                    '━━━━━━━━━━━━━━━━━━━━',
                    '• *Service Required:* ' + this.selectedService,
                    '• *Project Location:* ' + this.city
                ];
                if (this.notes.trim()) lines.push('• *Notes / Requirements:* ' + this.notes.trim());
                lines.push('', 'Hello Crayola team, I would like to discuss our project plans and explore how we can collaborate.');
                window.open('https://wa.me/{{ $whatsappNum }}?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener,noreferrer');
            }
        }"
        @keydown.escape.window="close()"
        @click.outside="close()"
    >
        <div
            class="cds-wa-card"
            role="dialog"
            aria-modal="true"
            aria-label="Crayola Design Studio Direct WhatsApp Chat"
            x-show="open"
            x-cloak
            x-transition:enter="cds-transition-enter"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="cds-transition-leave"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
        >
            <div class="cds-wa-card-header">
                <div class="cds-wa-card-brand">
                    <div class="cds-wa-avatar-wrap">
                        <img src="/logo.webp" alt="Crayola Design Studio" class="cds-wa-avatar" width="204" height="144" loading="lazy" decoding="async">
                        <span class="cds-wa-status-badge" title="Active on WhatsApp" aria-hidden="true"></span>
                    </div>
                    <div class="cds-wa-brand-details">
                        <p class="cds-wa-brand-title">Crayola Design Studio</p>
                        <p class="cds-wa-brand-sub">{{ $studioCities }}</p>
                        <div class="cds-wa-online-tag">
                            <span class="cds-wa-pulse-indicator" aria-hidden="true"></span>
                            <span>Online now</span>
                        </div>
                    </div>
                </div>
                <button type="button" x-ref="waClose" class="cds-wa-close-btn" @click="close()" aria-label="Close WhatsApp chat card">✕</button>
            </div>

            <div class="cds-wa-card-body">
                <div class="cds-wa-bubble">
                    <p>Hello! <span aria-hidden="true">👋 </span>Have an architectural or interior project in mind? Share your requirements with us.</p>
                </div>

                <div class="cds-wa-section-title">SELECT PROJECT TYPE:</div>
                <div class="cds-wa-chips-grid">
                    <template x-for="item in starters" :key="item.id">
                        <button
                            type="button"
                            class="cds-wa-chip"
                            :class="{ 'active': selectedService === item.service }"
                            @click="selectedService = item.service"
                        >
                            <span aria-hidden="true" x-text="item.icon + ' '"></span>
                            <span x-text="item.label"></span>
                        </button>
                    </template>
                </div>

                <div class="cds-wa-form-row">
                    <div class="cds-wa-field">
                        <label for="cds-wa-city">PROJECT LOCATION:</label>
                        <select id="cds-wa-city" x-model="city" class="cds-wa-select">
                            <option value="Bangalore">Bangalore</option>
                            <option value="Trichy">Trichy</option>
                            <option value="Chennai">Chennai</option>
                            <option value="Other South Indian Location">Other South Indian Location</option>
                        </select>
                    </div>
                </div>

                <div class="cds-wa-field">
                    <label for="cds-wa-notes">PROJECT BRIEF / DIMENSIONS (OPTIONAL):</label>
                    <textarea id="cds-wa-notes" rows="2" placeholder="e.g. 4,500 sq.ft villa in Whitefield, looking for elevation and walkthrough..." x-model="notes" class="cds-wa-textarea"></textarea>
                </div>

                <button type="button" class="cds-wa-action-btn" @click="launch()">
                    <svg class="cds-wa-svg-icon" viewBox="0 0 32 32" width="20" height="20" fill="currentColor" aria-hidden="true">
                        <path d="M16 2.5C8.544 2.5 2.5 8.544 2.5 16c0 2.666.776 5.15 2.115 7.24L3 29.5l6.45-1.583A13.43 13.43 0 0 0 16 29.5c7.456 0 13.5-6.044 13.5-13.5S23.456 2.5 16 2.5zm0 24.717c-2.31 0-4.475-.688-6.287-1.874l-.45-.296-3.83.94 1.03-3.69-.297-.473A11.168 11.168 0 0 1 4.783 16C4.783 9.815 9.815 4.783 16 4.783S27.217 9.815 27.217 16 22.185 27.217 16 27.217zm7.42-8.995c-.407-.203-2.408-1.188-2.78-1.324-.373-.135-.644-.203-.915.204-.271.407-1.05 1.323-1.288 1.595-.237.271-.475.305-.882.102-.407-.204-1.718-.633-3.272-2.02-1.21-1.078-2.026-2.41-2.264-2.817-.237-.407-.025-.627.178-.83.183-.183.407-.475.61-.712.204-.237.272-.407.408-.678.135-.271.068-.509-.034-.712-.102-.204-.916-2.205-1.255-3.02-.33-.794-.666-.686-.915-.698l-.78-.014c-.271 0-.712.102-1.085.509-.373.407-1.424 1.39-1.424 3.391s1.458 3.934 1.662 4.205c.203.271 2.87 4.382 6.953 6.146.971.42 1.73.67 2.321.859.976.31 1.864.266 2.566.162.783-.117 2.408-.984 2.747-1.933.34-.95.34-1.764.238-1.933-.102-.17-.373-.271-.78-.475z"/>
                    </svg>
                    <span>Connect on WhatsApp</span>
                    <span class="cds-wa-btn-arrow" aria-hidden="true">→</span>
                </button>
            </div>

            <div class="cds-wa-card-footer">
                <div class="cds-wa-footer-info">
                    <span>Direct Studio Call:</span>
                    <a href="tel:{{ $phoneRaw }}" class="cds-wa-call-link">{{ $studioPhone }}</a>
                </div>
                <div class="cds-wa-footer-meta">
                    <span>{{ $studioHours }}</span>
                </div>
            </div>
        </div>

        <button
            type="button"
            x-ref="waToggle"
            class="cds-wa-unified-btn"
            :class="{ 'active': open }"
            @click="toggle()"
            :aria-label="open ? 'Close WhatsApp Concierge Desk' : 'Chat on WhatsApp — Typically replies in 15 mins'"
            :aria-expanded="open"
        >
            <div class="cds-wa-btn-icon-wrap">
                <span class="cds-wa-close-icon" x-show="open" x-cloak aria-hidden="true">✕</span>
                <svg x-show="!open" class="cds-wa-icon-svg" viewBox="0 0 32 32" width="22" height="22" fill="currentColor" aria-hidden="true">
                    <path d="M16 2.5C8.544 2.5 2.5 8.544 2.5 16c0 2.666.776 5.15 2.115 7.24L3 29.5l6.45-1.583A13.43 13.43 0 0 0 16 29.5c7.456 0 13.5-6.044 13.5-13.5S23.456 2.5 16 2.5zm0 24.717c-2.31 0-4.475-.688-6.287-1.874l-.45-.296-3.83.94 1.03-3.69-.297-.473A11.168 11.168 0 0 1 4.783 16C4.783 9.815 9.815 4.783 16 4.783S27.217 9.815 27.217 16 22.185 27.217 16 27.217zm7.42-8.995c-.407-.203-2.408-1.188-2.78-1.324-.373-.135-.644-.203-.915.204-.271.407-1.05 1.323-1.288 1.595-.237.271-.475.305-.882.102-.407-.204-1.718-.633-3.272-2.02-1.21-1.078-2.026-2.41-2.264-2.817-.237-.407-.025-.627.178-.83.183-.183.407-.475.61-.712.204-.237.272-.407.408-.678.135-.271.068-.509-.034-.712-.102-.204-.916-2.205-1.255-3.02-.33-.794-.666-.686-.915-.698l-.78-.014c-.271 0-.712.102-1.085.509-.373.407-1.424 1.39-1.424 3.391s1.458 3.934 1.662 4.205c.203.271 2.87 4.382 6.953 6.146.971.42 1.73.67 2.321.859.976.31 1.864.266 2.566.162.783-.117 2.408-.984 2.747-1.933.34-.95.34-1.764.238-1.933-.102-.17-.373-.271-.78-.475z"/>
                </svg>
            </div>
            <div class="cds-wa-btn-content">
                <span class="cds-wa-btn-main" x-show="open" x-cloak>Close Concierge</span>
                <template x-if="!open">
                    <span>
                        <span class="cds-wa-btn-main">Chat with Principal Architect</span>
                        <span class="cds-wa-btn-meta">
                            <span class="cds-wa-live-dot" aria-hidden="true"></span>
                            <span>Typically replies in 15 mins</span>
                        </span>
                    </span>
                </template>
            </div>
        </button>
    </div>

    @livewireScripts

    {{-- Lightweight Progressive Scroll Reveal & Hero Parallax (Zero External Deps) --}}
    <script>
        (() => {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced || !('IntersectionObserver' in window)) return;

            const targets = Array.from(document.querySelectorAll('.reveal, .cine-reveal'));
            if (targets.length) {
                document.documentElement.classList.add('js-motion');
                const vh = window.innerHeight || 900;
                // Batch geometry reads BEFORE DOM writes (Gate 5: zero forced reflow)
                const measured = targets.map((el) => ({ el, top: el.getBoundingClientRect().top }));
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

                measured.forEach(({ el, top }) => {
                    if (top < vh * 0.92) {
                        el.classList.add('is-visible');
                    } else {
                        observer.observe(el);
                    }
                });
            }

            // Subtle GPU scroll parallax on home hero backdrop
            const heroImg = document.querySelector('[data-hero-parallax]');
            if (heroImg) {
                let ticking = false;
                const updateParallax = () => {
                    const y = Math.min(window.scrollY || 0, 1200);
                    heroImg.style.setProperty('--hero-drift', (y * 0.08).toFixed(1) + 'px');
                    heroImg.style.setProperty('--hero-scale', (1.04 + y * 0.00005).toFixed(4));
                    ticking = false;
                };
                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        window.requestAnimationFrame(updateParallax);
                        ticking = true;
                    }
                }, { passive: true });
            }
        })();
    </script>
</body>
</html>
