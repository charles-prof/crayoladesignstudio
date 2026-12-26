@extends('layouts.app')

@section('content')
@php
    $about = $content['about'] ?? [];
@endphp
<div class="page-wrapper">
    <section class="page-hero">
        <p class="page-hero-eyebrow reveal">About the Studio</p>
        <h1 class="reveal reveal-delay-1">Architecture<br>that feels like<br><em>home.</em></h1>
    </section>

    <section>
        <img
            src="/projects/selected/anthem-villa/hero-facade.webp"
            alt="Crayola Design Studio architectural exterior"
            width="1600"
            height="900"
            style="width:100%;height:65vh;object-fit:cover;object-position:center 45%;"
        >
    </section>

    <section class="section container">
        <div class="about-split">
            <div>
                <h2 class="about-intro-label reveal">{{ $about['whoWeAre']['heading'] ?? 'Who We Are' }}</h2>
                <p class="about-intro-text reveal reveal-delay-1">{{ $about['whoWeAre']['text'] ?? '' }}</p>
                <p class="about-body reveal reveal-delay-2">{{ $about['philosophy']['text'] ?? '' }}</p>

                <div class="about-stats" style="margin-top:4rem;">
                    <div class="stat-item reveal">
                        <h3>50+</h3>
                        <p>Projects Completed</p>
                    </div>
                    <div class="stat-item reveal reveal-delay-1">
                        <h3>02</h3>
                        <p>Studio Hubs (Bangalore &amp; Trichy)</p>
                    </div>
                    <div class="stat-item reveal reveal-delay-2">
                        <h3>3</h3>
                        <p>Core Services</p>
                    </div>
                    <div class="stat-item reveal reveal-delay-3">
                        <h3>100%</h3>
                        <p>Client Satisfaction</p>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="about-intro-label reveal" style="margin-bottom:2rem;">Our Process</h2>
                <ul class="process-list">
                    @foreach (($about['process'] ?? []) as $step)
                        <li>
                            <span class="process-num"></span>
                            <div class="process-content reveal">
                                <h3>{{ $step['title'] ?? '' }}</h3>
                                <p>{{ $step['description'] ?? '' }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="cta-strip">
        <h2 class="reveal">Let's build something meaningful together.</h2>
        <a href="{{ route('contact') }}" class="btn-outline-white reveal reveal-delay-1">Get in Touch</a>
    </section>
</div>
@endsection
