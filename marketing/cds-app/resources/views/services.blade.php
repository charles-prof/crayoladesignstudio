@extends('layouts.app')

@section('content')
@php
    $services = $content['services'] ?? [];
    $scope = $content['scopeMatrix'] ?? [];
    $whatsappNum = $content['contact']['whatsappNumber'] ?? '919698753213';
@endphp
<div class="page-wrapper">
    <section class="page-hero">
        <p class="page-hero-eyebrow reveal">What We Do</p>
        <h1 class="reveal reveal-delay-1">Design from<br>concept to<br>completion.</h1>
    </section>

    {{-- 01 — Interior Design --}}
    <section class="section container">
        <div class="service-showcase-item service-horizontal">
            <p class="service-content-num reveal">01 — {{ $services['interiorDesign']['heading'] ?? 'Interior Design' }}</p>
            <div class="service-media-widescreen reveal reveal-delay-1">
                <img src="/projects/mr-amar/kitchen-dining.webp" alt="Interior Design — Mr. Amar Residence" width="1600" height="900" loading="lazy">
            </div>
            <div class="service-horizontal-content reveal reveal-delay-2">
                <h2>{{ $services['interiorDesign']['oneLiner'] ?? '' }}</h2>
                <p>{{ $services['interiorDesign']['description'] ?? '' }}</p>
            </div>
        </div>
    </section>

    {{-- 02 — Exterior Design --}}
    <section class="section-sm container">
        <div class="service-showcase-item service-vertical">
            <div class="service-media-vertical reveal">
                <img src="/projects/selected/exterior/mrs-sridevi-illam.webp" alt="Exterior Architecture — Mrs. Sridevi Illam" width="1200" height="1500" loading="lazy">
            </div>
            <div class="service-content reveal reveal-delay-1">
                <p class="service-content-num">02 — {{ $services['exteriorDesign']['heading'] ?? 'Exterior Design' }}</p>
                <h2>{{ $services['exteriorDesign']['oneLiner'] ?? '' }}</h2>
                <p>{{ $services['exteriorDesign']['description'] ?? '' }}</p>
            </div>
        </div>
    </section>

    {{-- 03 — 3D Visualizations --}}
    <section class="section-sm container">
        <div class="service-showcase-item service-horizontal">
            <p class="service-content-num reveal">03 — {{ $services['archViz']['heading'] ?? '3D Visualizations' }}</p>
            <div class="service-media-widescreen reveal reveal-delay-1">
                <div class="service-video-container">
                    <img src="/videos/services-3d-walkthrough-poster.webp" alt="4K Cinematic Walkthrough preview" width="1600" height="900" loading="lazy" class="service-video" style="object-fit:cover;">
                    <div class="service-video-badge">
                        <span class="live-dot"></span>
                        <span>4K CINEMATIC WALKTHROUGH</span>
                    </div>
                </div>
            </div>
            <div class="service-horizontal-content reveal reveal-delay-2">
                <div>
                    <h2>{{ $services['archViz']['oneLiner'] ?? '' }}</h2>
                </div>
                <div>
                    <p>{{ $services['archViz']['description'] ?? '' }}</p>
                    <div class="service-actions" style="margin-top:2rem;">
                        <a href="{{ route('project', 'anthem-villa') }}" class="btn-solid-gold" style="display:inline-flex;align-items:center;gap:0.6rem;">
                            <span>EXPLORE WALKTHROUGH PROJECT</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Studio Capabilities Scope Matrix --}}
    <section id="scope-matrix" class="section container studio-scope-section">
        <div class="scope-section-header">
            <span class="scope-section-eyebrow reveal">{{ $scope['eyebrow'] ?? 'COMPREHENSIVE STUDIO SCOPE' }}</span>
            <h2 class="scope-section-title reveal reveal-delay-1">{{ $scope['heading'] ?? '' }}</h2>
            <p class="scope-section-subtext reveal reveal-delay-2">{{ $scope['subheading'] ?? '' }}</p>
        </div>

        <div class="scope-grid">
            @foreach (($scope['tiers'] ?? []) as $idx => $tier)
                @php $isAdv = ! empty($tier['isAdvanced']); @endphp
                <div class="scope-card reveal {{ $isAdv ? 'advanced-card' : '' }}">
                    <div class="scope-card-top">
                        <div class="scope-card-badge-wrap">
                            <span class="scope-phase-badge {{ $isAdv ? 'advanced-badge' : '' }}">
                                @if ($isAdv)<span class="live-sparkle-dot" aria-hidden="true"></span>@endif
                                {{ $tier['badge'] ?? '' }}
                            </span>
                            @if ($isAdv)
                                <span class="scope-status-chip">ADVANCED LAB</span>
                            @endif
                        </div>
                        <h3 class="scope-card-title">{{ $tier['title'] ?? '' }}</h3>
                        <p class="scope-card-tagline">{{ $tier['tagline'] ?? '' }}</p>
                    </div>

                    <div class="scope-card-divider"></div>

                    <div class="scope-card-deliverables">
                        <p class="deliverables-heading">DELIVERABLES SCOPE</p>
                        <ul class="deliverables-list">
                            @foreach (($tier['deliverables'] ?? []) as $item)
                                <li class="deliverable-item">
                                    <span class="deliverable-bullet" aria-hidden="true">{{ $isAdv ? '◆' : '✓' }}</span>
                                    <span class="deliverable-text">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="scope-card-footer">
                        @if ($isAdv)
                            <div class="advanced-action-group">
                                <a
                                    href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode($tier['whatsappPrompt'] ?? 'Hello Crayola Design Studio, I would like to discuss Phase 2 VR scope.') }}"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="btn-scope-wa"
                                >
                                    <span>{{ $tier['ctaText'] ?? 'Discuss VR Scope' }}</span>
                                </a>
                                @if (! empty($tier['proofLink']))
                                    <a href="{{ $tier['proofLink'] }}" class="scope-proof-link">{{ $tier['proofLabel'] ?? 'View Case Study' }}</a>
                                @endif
                            </div>
                        @else
                            <div class="standard-action-group">
                                @if (! empty($tier['productHighlight']))
                                    <a href="{{ $tier['productHighlight']['link'] }}" class="scope-product-highlight-badge">
                                        <span class="product-highlight-pill">PRODUCT CGI SPOTLIGHT</span>
                                        <span class="product-highlight-name">{{ $tier['productHighlight']['title'] }} →</span>
                                    </a>
                                @endif
                                @if (! empty($tier['proofLink']))
                                    <a href="{{ $tier['proofLink'] }}" class="scope-proof-link-standard">
                                        <span>{{ $tier['proofLabel'] ?? 'View Proof' }}</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="cta-strip">
        <h2 class="reveal">Ready to transform your space?</h2>
        <a href="{{ route('contact') }}" class="btn-outline-white reveal reveal-delay-1">Start a Project</a>
    </section>
</div>
@endsection
