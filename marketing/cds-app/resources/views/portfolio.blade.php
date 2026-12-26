<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet" />
    <title>Crayola Design Studio — Laravel + Livewire + Volt Staging (v4a)</title>
    <link rel="stylesheet" href="{{ asset('css/cds-preview.css') }}" />
    @livewireStyles
  </head>
  <body>
    <header class="site-header">
      <div class="container header-inner">
        <a href="#top" class="brand">
          <span class="brand-mark" aria-hidden="true"></span>
          <span class="brand-text">Crayola Design Studio</span>
        </a>
        <nav class="site-nav" aria-label="Primary">
          <a href="#work">Work</a>
          <a href="#process">Process</a>
          <a href="#contact">Contact</a>
          <a class="nav-cta" href="{{ url('/api/health') }}">Health JSON</a>
        </nav>
      </div>
    </header>

    <main id="top">
      <section class="hero">
        <div class="container">
          <p class="eyebrow">{{ data_get($content, 'home.hero.cities', 'Bangalore · Trichy') }}</p>
          <h1 class="hero-title">{{ data_get($content, 'home.hero.headline', 'Designing spaces that breathe.') }}</h1>
          <p class="hero-sub">{{ data_get($content, 'home.hero.subheadline', '') }}</p>
          <div class="hero-meta">
            <span class="badge">{{ $projectCount }} Published Works</span>
            <span class="badge">{{ $teamCount }} Team Entries</span>
            <span class="badge badge-accent">v4a · Laravel 13 + Livewire 4 + Volt</span>
          </div>
        </div>
      </section>

      <section id="work" class="section">
        <div class="container">
          <livewire:portfolio-preview />
        </div>
      </section>

      <section id="process" class="section section-dark">
        <div class="container">
          <p class="eyebrow eyebrow-gold">METHOD</p>
          <h2 class="section-title">How We Deliver</h2>
          <div class="process-grid">
            @foreach (data_get($content, 'about.process', []) as $step)
              <div class="process-card">
                <span class="step-num">{{ $step['step'] ?? '' }}</span>
                <h3 class="card-title">{{ $step['title'] ?? '' }}</h3>
                <p class="card-meta">{{ $step['description'] ?? '' }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    </main>

    <footer id="contact" class="site-footer">
      <div class="container footer-inner">
        <p class="footer-crafted">
          Crafted by <a href="https://charnithi.com" target="_blank" rel="noopener noreferrer">Charnithi Software</a> ·
          <a href="https://productions.charnithi.com/case-studies/spatial-interactive-ui" target="_blank" rel="noopener noreferrer">Spatial UI Case Study</a>
        </p>
        <p class="footer-copy">© 2026 Crayola Design Studio · Bangalore · Trichy · Staging (noindex)</p>
      </div>
    </footer>

    @livewireScripts
  </body>
</html>
