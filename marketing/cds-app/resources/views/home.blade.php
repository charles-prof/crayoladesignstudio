@extends('layouts.app')

@push('head')
    <link rel="preload" as="image" href="/hero-poster.webp" imagesrcset="/hero-poster-mobile.webp 960w, /hero-poster.webp 1920w" imagesizes="100vw" fetchpriority="high" type="image/webp">
@endpush

@section('content')
@php
    $home = $content['home'] ?? [];
    $hero = $home['hero'] ?? [];
    $intro = $home['intro'] ?? [];
    $teaser = $home['servicesTeaser'] ?? [];
    $cta = $home['cta'] ?? [];
    $services = $content['services'] ?? [];
    $whatsappNum = $content['contact']['whatsappNumber'] ?? '919698753213';
@endphp

<div class="cinematic-canvas" aria-hidden="true" style="position:fixed;inset:0;z-index:0;background:var(--dark-stage);">
    <picture>
        <source media="(max-width: 768px)" srcset="/hero-poster-mobile.webp" type="image/webp">
        <img data-hero-parallax src="/hero-poster.webp" alt="" width="1920" height="1080" fetchpriority="high" style="width:100%;height:100%;object-fit:cover;opacity:0.62;">
    </picture>
    <div style="position:absolute;inset:0;background:linear-gradient(180deg, rgba(14,14,14,0.35) 0%, rgba(14,14,14,0.68) 65%, rgba(14,14,14,0.92) 100%);"></div>
</div>

<div class="page-wrapper" style="background:transparent;position:relative;z-index:1;">
    {{-- Section 1: Pure Immersive Welcome Banner --}}
    <section class="cinematic-section immersive-banner-section">
        <button
            type="button"
            class="banner-scroll-indicator"
            onclick="document.getElementById('studio-statement')?.scrollIntoView({ behavior: 'smooth' })"
            aria-label="Scroll down to explore"
        >
            <span class="scroll-indicator-text">EXPLORE</span>
            <span class="scroll-indicator-arrow">↓</span>
        </button>
    </section>

    {{-- Section 2: Studio Statement & Direct Action --}}
    <section id="studio-statement" class="cinematic-section hero-section statement-section">
        <div class="hero-eyebrow">
            <span class="studio-pill">CRAYOLA DESIGN STUDIO</span>
            <span class="cities-badge">BANGALORE · TRICHY</span>
        </div>

        <h1 class="hero-headline">{{ $hero['headline'] ?? 'Design That Speaks For Itself.' }}</h1>
        <p class="hero-subline">{{ $hero['subheadline'] ?? '' }}</p>

        <div class="hero-actions">
            <a href="{{ route('portfolio') }}" class="btn-hero-primary">EXPLORE WORKS</a>
            <a href="{{ route('contact') }}" class="btn-hero-secondary">START A PROJECT</a>
        </div>
    </section>

    {{-- Section 3: Architectural Philosophy --}}
    <section class="cinematic-section philosophy-section">
        <div class="section-eyebrow cine-reveal">OUR APPROACH</div>
        <h2 class="cine-reveal philosophy-heading">{{ $intro['heading'] ?? '' }}</h2>
        <p class="cine-reveal philosophy-text">{{ $intro['text'] ?? '' }}</p>
        <div class="philosophy-meta cine-reveal">
            <div class="meta-block">
                <span class="meta-num">02</span>
                <span class="meta-label">Studio Hubs</span>
            </div>
            <div class="meta-block">
                <span class="meta-num">100%</span>
                <span class="meta-label">Photorealistic Accuracy</span>
            </div>
            <div class="meta-block">
                <span class="meta-num">03</span>
                <span class="meta-label">Design Disciplines</span>
            </div>
        </div>
    </section>

    {{-- Section 4: Services Pillars --}}
    <section class="cinematic-section services-section">
        <div class="container" style="margin:0;padding:0;">
            <div class="services-header cine-reveal">
                <span class="section-eyebrow">CORE DISCIPLINES</span>
                <h2 class="section-title">{{ $teaser['heading'] ?? 'What We Do' }}</h2>
            </div>

            <div class="services-teaser-grid">
                <div class="service-teaser-item cine-reveal">
                    <p class="service-num">01</p>
                    <h3>{{ $services['interiorDesign']['heading'] ?? 'Interior Design' }}</h3>
                    <p>{{ $services['interiorDesign']['oneLiner'] ?? '' }}</p>
                    <a href="{{ route('services') }}" class="service-link" aria-label="View Interior Design scope">View Scope →</a>
                </div>
                <div class="service-teaser-item cine-reveal">
                    <p class="service-num">02</p>
                    <h3>{{ $services['exteriorDesign']['heading'] ?? 'Exterior Design' }}</h3>
                    <p>{{ $services['exteriorDesign']['oneLiner'] ?? '' }}</p>
                    <a href="{{ route('services') }}" class="service-link" aria-label="View Exterior Design scope">View Scope →</a>
                </div>
                <div class="service-teaser-item cine-reveal">
                    <p class="service-num">03</p>
                    <h3>{{ $services['archViz']['heading'] ?? '3D Visualizations' }}</h3>
                    <p>{{ $services['archViz']['oneLiner'] ?? '' }}</p>
                    <a href="{{ route('services') }}" class="service-link" aria-label="View 3D Visualizations scope">View Scope →</a>
                </div>
            </div>

            <div class="services-scope-cta cine-reveal" style="margin-top:2.8rem;text-align:center;">
                <a href="{{ route('services') }}#scope-matrix" class="btn-scope-pill">
                    <span class="scope-pill-sparkle" aria-hidden="true">✦</span>
                    <span>EXPLORE COMPLETE STUDIO SCOPE: 2D · 3D · ADVANCED VR LAB</span>
                    <span class="scope-pill-arrow" aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Section 5: Featured Authentic Projects --}}
    <section class="cinematic-section featured-projects-section">
        <div class="container" style="margin:0;padding:0;width:100%;">
            <div class="featured-header cine-reveal">
                <div>
                    <span class="section-eyebrow">SELECTED WORKS</span>
                    <h2 class="section-title">ORIGINAL ARCHITECTURE</h2>
                </div>
                <a href="{{ route('portfolio') }}" class="btn-view-all">VIEW ALL PROJECTS →</a>
            </div>

            <div class="featured-grid">
                @foreach ($featuredProjects as $p)
                    <a href="{{ route('project', $p['id']) }}" class="featured-card cine-reveal">
                        <div class="featured-image-wrap">
                            <img src="{{ $p['cardThumbnail'] ?? $p['thumbnail'] }}" alt="{{ $p['title'] }}" width="800" height="533" loading="lazy" decoding="async" style="object-position: {{ $p['cardPosition'] ?? $p['heroPosition'] ?? 'center 50%' }};">
                            <span class="featured-category">{{ ($p['category'] ?? '') === '3d-viz' ? '3D Visualization' : ($p['category'] ?? '') }}</span>
                            @if (! empty($p['badge']))
                                <span style="position:absolute;top:1rem;left:1rem;background:rgba(14,14,14,0.88);backdrop-filter:blur(8px);border:1px solid var(--gold-glow);color:var(--gold);font-family:var(--font-mono);font-size:0.62rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.65rem;border-radius:3px;z-index:2;">
                                    {{ $p['badge'] }}
                                </span>
                            @endif
                        </div>
                        <div class="featured-info">
                            <div class="featured-meta-row">
                                <span class="featured-loc">{{ $p['location'] ?? '' }}</span>
                                <span class="featured-year">{{ $p['year'] ?? '' }}</span>
                            </div>
                            <h3>{{ $p['title'] }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section 6: Monumental Call to Action --}}
    <section class="cinematic-section cta-section">
        <span class="section-eyebrow cine-reveal">START A CONVERSATION</span>
        <h2 class="cine-reveal cta-headline">{{ $cta['heading'] ?? 'Ready to begin?' }}</h2>
        <p class="cine-reveal cta-subtext">
            Available for architectural, interior, and 3D visualization commissions across Bangalore and Trichy.
        </p>
        <div class="cta-actions-group cine-reveal">
            <a href="{{ route('contact') }}" class="btn-dark cta-btn">{{ $cta['buttonText'] ?? 'Get in Touch' }}</a>
            <a
                href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode('Hello Crayola Design Studio, I would like to discuss our upcoming architectural project.') }}"
                target="_blank"
                rel="noreferrer"
                class="btn-whatsapp-outline"
            >
                <svg viewBox="0 0 32 32" width="18" height="18" fill="currentColor" aria-hidden="true">
                    <path d="M16 2.5C8.544 2.5 2.5 8.544 2.5 16c0 2.666.776 5.15 2.115 7.24L3 29.5l6.45-1.583A13.43 13.43 0 0 0 16 29.5c7.456 0 13.5-6.044 13.5-13.5S23.456 2.5 16 2.5zm0 24.717c-2.31 0-4.475-.688-6.287-1.874l-.45-.296-3.83.94 1.03-3.69-.297-.473A11.168 11.168 0 0 1 4.783 16C4.783 9.815 9.815 4.783 16 4.783S27.217 9.815 27.217 16 22.185 27.217 16 27.217zm7.42-8.995c-.407-.203-2.408-1.188-2.78-1.324-.373-.135-.644-.203-.915.204-.271.407-1.05 1.323-1.288 1.595-.237.271-.475.305-.882.102-.407-.204-1.718-.633-3.272-2.02-1.21-1.078-2.026-2.41-2.264-2.817-.237-.407-.025-.627.178-.83.183-.183.407-.475.61-.712.204-.237.272-.407.408-.678.135-.271.068-.509-.034-.712-.102-.204-.916-2.205-1.255-3.02-.33-.794-.666-.686-.915-.698l-.78-.014c-.271 0-.712.102-1.085.509-.373.407-1.424 1.39-1.424 3.391s1.458 3.934 1.662 4.205c.203.271 2.87 4.382 6.953 6.146.971.42 1.73.67 2.321.859.976.31 1.864.266 2.566.162.783-.117 2.408-.984 2.747-1.933.34-.95.34-1.764.238-1.933-.102-.17-.373-.271-.78-.475z"/>
                </svg>
                <span>Instant WhatsApp Chat →</span>
            </a>
        </div>
    </section>
</div>
@endsection
