@extends('layouts.app')

@section('content')
@php
    $images = array_values(array_map(fn ($img) => is_string($img) ? $img : ($img['url'] ?? ''), $project['images'] ?? []));
    $captions = $project['imageCaptions'] ?? [];
    $fullWidthIndexes = $project['fullWidthIndexes'] ?? [0, 3];
    $fullAspect = $project['fullAspect'] ?? '16 / 9';
    $halfAspect = $project['halfAspect'] ?? ($project['cardAspect'] ?? '16 / 9');
    $masterplanPins = $project['masterplanPins'] ?? null;
    $commercialZones = $project['commercialZones'] ?? null;
    $placeholder = $content['projectPlaceholder'] ?? 'A curated architectural study balancing natural light, tactile materials, and spatial calm.';
@endphp
<div
    class="page-wrapper"
    x-data="{
        lightboxOpen: false,
        lightboxIndex: 0,
        images: {{ Js::from($images) }},
        captions: {{ Js::from($captions) }},
        title: {{ Js::from($project['title'] ?? '') }},
        openLightbox(idx) {
            this.lightboxIndex = idx;
            this.lightboxOpen = true;
            document.body.style.overflow = 'hidden';
        },
        closeLightbox() {
            this.lightboxOpen = false;
            document.body.style.overflow = '';
        },
        nextImage() {
            if (!this.images.length) return;
            this.lightboxIndex = (this.lightboxIndex + 1) % this.images.length;
        },
        prevImage() {
            if (!this.images.length) return;
            this.lightboxIndex = (this.lightboxIndex - 1 + this.images.length) % this.images.length;
        }
    }"
    @keydown.escape.window="if (lightboxOpen) closeLightbox()"
    @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
    @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
>
    {{-- Project Hero --}}
    <div class="project-hero {{ ! empty($project['heroVertical']) ? 'project-hero--vertical' : '' }}">
        @if (! empty($project['heroVertical']))
            <div class="project-hero-ambient" style="background-image:url('{{ $project['thumbnail'] }}');" aria-hidden="true"></div>
        @endif
        <img src="{{ $project['thumbnail'] }}" alt="{{ $project['title'] }}" width="1600" height="900" fetchpriority="high" style="object-position: {{ $project['heroPosition'] ?? 'center center' }};">
        <button type="button" class="hero-lightbox-btn" @click="openLightbox(0)" aria-label="View full uncropped render">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
            </svg>
            <span>EXPAND VIEW</span>
        </button>
        <div class="project-hero-meta">
            <div>
                <h1 class="reveal">{{ $project['title'] }}</h1>
            </div>
            <div class="project-hero-meta-right reveal reveal-delay-1">
                <p>{{ $project['category'] ?? '' }}</p>
                <p>{{ $project['location'] ?? '' }}</p>
                <p>{{ $project['year'] ?? '' }}</p>
            </div>
        </div>
    </div>

    {{-- Project Body --}}
    <section class="section container">
        <div class="project-body">
            <div class="project-meta-col">
                <div class="project-meta-item reveal">
                    <p class="project-meta-label">Service</p>
                    <p class="project-meta-value" style="text-transform:capitalize;">{{ $project['category'] ?? '' }}</p>
                </div>
                <div class="project-meta-item reveal reveal-delay-1">
                    <p class="project-meta-label">Location</p>
                    <p class="project-meta-value">{{ $project['location'] ?? '' }}</p>
                </div>
                <div class="project-meta-item reveal reveal-delay-2">
                    <p class="project-meta-label">Area</p>
                    <p class="project-meta-value">{{ $project['area'] ?? '' }}</p>
                </div>
                <div class="project-meta-item reveal reveal-delay-3">
                    <p class="project-meta-label">Year</p>
                    <p class="project-meta-value">{{ $project['year'] ?? '' }}</p>
                </div>
            </div>
            <div class="project-text">
                @if (! empty($project['description']) && is_array($project['description']))
                    @foreach ($project['description'] as $para)
                        <p class="reveal">{{ $para }}</p>
                    @endforeach
                @else
                    <p class="reveal">{{ $placeholder }}</p>
                    <p class="reveal reveal-delay-1">Every detail was considered — from the initial sketches to the final material selection. We focused on creating a seamless flow that enhances both the aesthetic and functional aspects of the environment.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- Interactive 3D Masterplan Pins (Rudra) --}}
    @if (! empty($masterplanPins) && is_array($masterplanPins))
        <section class="container" style="margin-bottom:6rem;" x-data="{ activePin: 0, pins: {{ Js::from($masterplanPins) }} }">
            <div class="gallery-section-header reveal">
                <span class="section-eyebrow">INTERACTIVE MASTERPLAN</span>
                <h2 class="gallery-section-title">Explore Key Masterplan Zones</h2>
                <p class="gallery-section-sub">Select a zone pin below to inspect spatial details and render views</p>
            </div>
            <div class="zone-pills-row">
                @foreach ($masterplanPins as $i => $pin)
                    <button
                        type="button"
                        class="zone-pill-btn"
                        :class="{ 'active': activePin === {{ $i }} }"
                        @click="activePin = {{ $i }}"
                    >
                        {{ ($pin['id'] ?? $i + 1) }} · {{ $pin['title'] ?? $pin['label'] ?? 'Zone' }}
                    </button>
                @endforeach
            </div>
            @foreach ($masterplanPins as $i => $pin)
                <div x-show="activePin === {{ $i }}" x-cloak style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius-md);padding:1.75rem;color:var(--white);">
                    <h3 style="margin:0 0 0.5rem;color:var(--gold);">{{ $pin['title'] ?? $pin['label'] ?? 'Zone' }}</h3>
                    <p style="margin:0;color:rgba(255,255,255,0.82);line-height:1.6;">{{ $pin['description'] ?? $pin['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Interactive Commercial Walkthrough Zones --}}
    @if (! empty($commercialZones) && is_array($commercialZones))
        <section class="container" style="margin-bottom:6rem;" x-data="{ activeZone: 0 }">
            <div class="gallery-section-header reveal">
                <span class="section-eyebrow">ZONE WALKTHROUGH</span>
                <h2 class="gallery-section-title">Interactive Workspace Zones</h2>
            </div>
            <div class="zone-pills-row">
                @foreach ($commercialZones as $i => $zone)
                    <button
                        type="button"
                        class="zone-pill-btn"
                        :class="{ 'active': activeZone === {{ $i }} }"
                        @click="activeZone = {{ $i }}"
                    >
                        {{ $zone['name'] ?? $zone['title'] ?? 'Zone ' . ($i + 1) }}
                    </button>
                @endforeach
            </div>
            @foreach ($commercialZones as $i => $zone)
                <div x-show="activeZone === {{ $i }}" x-cloak style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:var(--radius-md);padding:1.75rem;color:var(--white);">
                    <h3 style="margin:0 0 0.5rem;color:var(--gold);">{{ $zone['name'] ?? $zone['title'] ?? 'Zone' }}</h3>
                    <p style="margin:0;color:rgba(255,255,255,0.82);line-height:1.6;">{{ $zone['description'] ?? $zone['summary'] ?? '' }}</p>
                </div>
            @endforeach
        </section>
    @endif

    {{-- Project Gallery --}}
    <section class="container project-gallery-section" style="margin-bottom:8rem;">
        <div class="gallery-section-header reveal">
            <span class="section-eyebrow">PROJECT GALLERY</span>
            <h2 class="gallery-section-title">3D Elevations &amp; Interior Views</h2>
            <p class="gallery-section-sub">Click any image to view full high-resolution renders and room details</p>
        </div>

        <div class="project-images">
            @foreach ($images as $idx => $imgUrl)
                @php
                    $isFull = in_array($idx, $fullWidthIndexes, true);
                    $aspect = $isFull ? $fullAspect : $halfAspect;
                    $caption = $captions[$idx] ?? null;
                @endphp
                <div class="project-image-card {{ $isFull ? 'full' : 'half' }} reveal" role="button" tabindex="0" aria-label="Expand {{ $caption ?? ($project['title'] . ' render ' . ($idx + 1)) }}" @click="openLightbox({{ $idx }})" @keydown.enter.prevent="openLightbox({{ $idx }})" @keydown.space.prevent="openLightbox({{ $idx }})">
                    <div class="project-image-inner">
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $caption ?? ($project['title'] . ' perspective ' . ($idx + 1)) }}"
                            width="1200"
                            height="675"
                            loading="lazy"
                            style="aspect-ratio: {{ $aspect }};"
                        >
                        <div class="project-image-overlay">
                            <span class="image-expand-icon">VIEW FULL RESOLUTION</span>
                        </div>
                    </div>
                    @if ($caption)
                        <div class="project-image-caption" style="margin-top:0.75rem;display:flex;align-items:center;justify-content:space-between;font-size:0.75rem;font-family:var(--font-mono);color:rgba(255,255,255,0.65);letter-spacing:0.04em;">
                            <span>{{ $caption }}</span>
                            <span style="color:var(--gold);opacity:0.85;font-weight:600;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Next Project --}}
    <a href="{{ route('project', $nextProject['id']) }}" class="next-project">
        <div>
            <p class="next-label">Next Project</p>
            <h3>{{ $nextProject['title'] }}</h3>
        </div>
        <span class="arrow">→</span>
    </a>

    {{-- Full-Screen Lightbox (Alpine.js) --}}
    <div class="cds-lightbox" role="dialog" aria-modal="true" aria-label="High-resolution render viewer" x-show="lightboxOpen" x-cloak @click="closeLightbox()">
        <div class="lightbox-backdrop"></div>
        <div class="lightbox-content" @click.stop>
            <div class="lightbox-top-bar">
                <div class="lightbox-meta">
                    <span class="lightbox-counter" x-text="String(lightboxIndex + 1).padStart(2, '0') + ' / ' + String(images.length).padStart(2, '0')"></span>
                    <span class="lightbox-sep" aria-hidden="true">|</span>
                    <span class="lightbox-title" x-text="captions[lightboxIndex] ? (title + ' · ' + captions[lightboxIndex]) : title"></span>
                </div>
                <button type="button" class="lightbox-close-btn" @click="closeLightbox()" aria-label="Close viewer">✕</button>
            </div>
            <div class="lightbox-image-stage">
                <button type="button" class="lightbox-nav-btn prev" @click.stop="prevImage()" aria-label="Previous image">‹</button>
                <img class="lightbox-img" width="1600" height="900" :src="images[lightboxIndex]" :alt="title + ' full render ' + (lightboxIndex + 1)">
                <button type="button" class="lightbox-nav-btn next" @click.stop="nextImage()" aria-label="Next image">›</button>
            </div>
            <div class="lightbox-footer">
                <p>Press ESC to exit · Arrow keys to navigate</p>
            </div>
        </div>
    </div>
</div>
@endsection
