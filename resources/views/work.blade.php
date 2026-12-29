@extends('layouts.app')

@section('content')
<div class="page-wrapper" x-data="{ filter: 'all' }">
    <section class="page-hero">
        <p class="page-hero-eyebrow reveal">Portfolio</p>
        <h1 class="reveal reveal-delay-1">Selected<br>Works.</h1>
    </section>

    <section class="section container">
        <div class="portfolio-filters-wrap reveal">
            <div class="portfolio-filters">
                <button type="button" class="filter-btn" :class="{ 'active': filter === 'all' }" @click="filter = 'all'">All Works</button>
                <button type="button" class="filter-btn" :class="{ 'active': filter === 'interior' }" @click="filter = 'interior'">Interior</button>
                <button type="button" class="filter-btn" :class="{ 'active': filter === 'exterior' }" @click="filter = 'exterior'">Exterior</button>
                <button type="button" class="filter-btn" :class="{ 'active': filter === '3d-viz' }" @click="filter = '3d-viz'">3D Visualizations</button>
            </div>
        </div>

        <div class="portfolio-grid" style="margin-top:4rem;">
            @foreach ($projects as $project)
                <a
                    href="{{ route('project', $project['id']) }}"
                    class="portfolio-card reveal"
                    x-show="filter === 'all' || filter === '{{ $project['category'] ?? '' }}'"
                    x-transition
                >
                    <div class="card-image" style="position:relative;">
                        <img
                            src="{{ $project['thumbnail'] }}"
                            alt="{{ $project['title'] }}"
                            width="800"
                            height="533"
                            loading="lazy"
                            style="object-position: {{ $project['cardPosition'] ?? $project['heroPosition'] ?? 'center 50%' }};"
                        >
                        @if (! empty($project['badge']))
                            <span style="position:absolute;top:0.85rem;left:0.85rem;background:rgba(12,12,12,0.85);backdrop-filter:blur(6px);border:1px solid var(--gold-glow);color:var(--gold);font-family:var(--font-mono);font-size:0.62rem;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.65rem;border-radius:3px;z-index:2;">
                                {{ $project['badge'] }}
                            </span>
                        @endif
                    </div>
                    <h3>{{ $project['title'] }}</h3>
                    <p class="card-cat">
                        {{ ($project['category'] ?? '') === '3d-viz' ? '3D Visualization' : ($project['category'] ?? '') }} · {{ $project['location'] ?? '' }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>
</div>
@endsection
