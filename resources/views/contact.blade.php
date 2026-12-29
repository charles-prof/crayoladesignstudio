@extends('layouts.app')

@section('content')
@php
    $contact = $content['contact'] ?? [];
    $studioPhone = $contact['phone'] ?? '+91 96987 53213';
    $phoneRaw = $contact['phoneRaw'] ?? '+919698753213';
    $whatsappNum = $contact['whatsappNumber'] ?? '919698753213';
    $studioEmail = $contact['email'] ?? 'crayoladesignstudio@gmail.com';
    $studioCities = $contact['cities'] ?? 'Bangalore · Trichy';
    $studioHours = $contact['hours'] ?? 'Mon – Sat: 9:00 AM – 8:00 PM IST';
    $instagramUrl = $contact['instagramUrl'] ?? 'https://www.instagram.com/crayola_design_studio/';
@endphp
<div class="page-wrapper">
    <section class="page-hero">
        <p class="page-hero-eyebrow reveal">DIRECT STUDIO CONCIERGE</p>
        <h1 class="reveal reveal-delay-1">Start your<br>project today.</h1>
        <p class="contact-hero-subline reveal reveal-delay-2">
            Direct line to our principal design and photorealistic 3D visualization practice across Bangalore and Trichy.
        </p>
    </section>

    <section class="section container">
        <div class="contact-grid">
            {{-- Left Column --}}
            <div class="contact-sidebar">
                <div class="contact-priority-card reveal">
                    <div class="priority-badge">
                        <span class="live-pulse-dot"></span>
                        <span>FASTEST RESPONSE · TYPICALLY &lt; 15 MINS</span>
                    </div>
                    <h2 class="priority-title">Direct WhatsApp Consultation</h2>
                    <p class="priority-desc">
                        Share your floor plans, CAD drawings, elevation ideas, or site location directly with our principal design team for rapid spatial feedback and estimates.
                    </p>
                    <a
                        href="https://wa.me/{{ $whatsappNum }}?text={{ rawurlencode('Hello Crayola Design Studio, I would like to consult with your lead architect about our upcoming project.') }}"
                        target="_blank"
                        rel="noreferrer"
                        class="btn-whatsapp-priority"
                    >
                        <span>Chat on WhatsApp ({{ $studioPhone }})</span>
                        <span class="btn-arrow">→</span>
                    </a>
                    <div class="priority-footer-note">
                        <span>Direct Studio Call:</span>
                        <a href="tel:{{ $phoneRaw }}" class="priority-call-link">{{ $studioPhone }}</a>
                    </div>
                </div>

                <div class="contact-details-panel reveal reveal-delay-1">
                    <div class="contact-detail">
                        <p class="contact-detail-label">OFFICIAL EMAIL</p>
                        <p class="contact-detail-value"><a href="mailto:{{ $studioEmail }}" class="contact-text-link">{{ $studioEmail }} ↗</a></p>
                    </div>
                    <div class="contact-detail">
                        <p class="contact-detail-label">STUDIO HUBS</p>
                        <p class="contact-detail-value">{{ $studioCities }}</p>
                        <p class="contact-detail-subtext">In-person architectural site consultations &amp; spatial reviews in Trichy &amp; Bangalore.</p>
                    </div>
                    <div class="contact-detail">
                        <p class="contact-detail-label">STUDIO HOURS</p>
                        <p class="contact-detail-value">{{ $studioHours }}</p>
                    </div>
                    <div class="contact-detail">
                        <p class="contact-detail-label">INSTAGRAM PORTFOLIO</p>
                        <p class="contact-detail-value"><a href="{{ $instagramUrl }}" target="_blank" rel="noreferrer" class="contact-text-link">@crayola_design_studio ↗</a></p>
                    </div>
                </div>

                <div class="contact-offices-panel reveal reveal-delay-2">
                    <p class="contact-detail-label" style="margin-bottom:1rem;">OFFICE ADDRESSES</p>
                    <div class="office-card">
                        <div class="office-card-header"><span class="office-tag">Trichy Office</span></div>
                        <p class="office-address-line">No. 10/D2, Radha Krishnan Colony 5th Cross,<br>Sasdri Road, Tennur,<br>Trichy - 620017, Tamil Nadu</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=No.+10%2FD2%2C+Radha+Krishnan+Colony+5th+Cross%2C+Sasdri+Road%2C+Tennur%2C+Trichy+-+620017" target="_blank" rel="noreferrer" class="office-maps-btn">
                            <span>Open in Google Maps ↗</span>
                        </a>
                    </div>
                    <div class="office-card" style="margin-top:1rem;">
                        <div class="office-card-header">
                            <span class="office-tag">Bangalore Office</span>
                            <h4 class="office-name">Hustlehub Tech Park</h4>
                        </div>
                        <p class="office-address-line">36/5, Somasundarapalya, 27th Main Rd,<br>Sector 2, HSR Layout,<br>Bengaluru - 560102, Karnataka</p>
                        <a href="https://maps.app.goo.gl/zmPooNU9JzCFq8js6" target="_blank" rel="noreferrer" class="office-maps-btn">
                            <span>Open in Google Maps ↗</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Column: Interactive Consultation Brief (Alpine.js) --}}
            <div
                class="contact-form-wrapper reveal reveal-delay-1"
                x-data="{
                    firstName: '', lastName: '', phone: '', email: '',
                    city: 'Bangalore', service: 'Luxury Villa Architecture',
                    area: '3,000 – 6,000 sq.ft', message: '',
                    submitted: false, lastWaUrl: '',
                    buildMsg() {
                        const fullName = (this.firstName.trim() + ' ' + this.lastName.trim()).trim() || 'Prospective Client';
                        const lines = [
                            '*New Project Consultation | Crayola Design Studio*',
                            '━━━━━━━━━━━━━━━━━━━━━━━━━━',
                            '• *Client Name:* ' + fullName,
                            '• *Phone / WhatsApp:* ' + (this.phone || 'Not provided'),
                            '• *Email:* ' + (this.email || 'Not provided'),
                            '• *Project City:* ' + this.city,
                            '• *Service Required:* ' + this.service,
                            '• *Estimated Scale / Area:* ' + this.area
                        ];
                        if (this.message.trim()) lines.push('• *Project Vision / Details:* ' + this.message.trim());
                        lines.push('', 'Hello Crayola team, I submitted this inquiry via your website and would like to consult with your lead architect regarding our project.');
                        return lines.join('\n');
                    },
                    submitWa() {
                        this.lastWaUrl = 'https://wa.me/{{ $whatsappNum }}?text=' + encodeURIComponent(this.buildMsg());
                        this.submitted = true;
                        window.open(this.lastWaUrl, '_blank', 'noopener,noreferrer');
                    },
                    sendEmail() {
                        const fullName = (this.firstName.trim() + ' ' + this.lastName.trim()).trim() || 'Prospective Client';
                        const subject = 'Project Inquiry: ' + this.service + ' in ' + this.city + ' - ' + fullName;
                        window.location.href = 'mailto:{{ $studioEmail }}?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(this.buildMsg().replaceAll('*', ''));
                    }
                }"
            >
                <div class="form-header-box">
                    <h2 class="form-main-heading">Project Consultation Brief</h2>
                    <p class="form-main-subhead">
                        Fill out the parameters below. You can send the brief directly via WhatsApp for instant review or submit via email.
                    </p>
                </div>

                <div class="form-success-card" x-show="submitted" x-cloak>
                    <div class="success-icon">✓</div>
                    <h3 class="success-title">Inquiry Prepared Successfully</h3>
                    <p class="success-text">Your project brief has been formatted. If WhatsApp did not open automatically, tap the button below to connect with our team:</p>
                    <a :href="lastWaUrl" target="_blank" rel="noreferrer" class="btn-whatsapp-priority" style="width:100%;justify-content:center;margin-top:1.5rem;">
                        <span>Launch WhatsApp Chat Now</span><span>→</span>
                    </a>
                    <div class="success-secondary-actions">
                        <button type="button" @click="sendEmail()" class="btn-outline-action">✉ Send as Email Instead</button>
                        <button type="button" @click="submitted = false" class="btn-text-action">← Edit Information</button>
                    </div>
                </div>

                <form class="contact-form" x-show="!submitted" @submit.prevent="submitWa()">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <input id="firstName" type="text" placeholder="e.g. Rahul" x-model="firstName" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <input id="lastName" type="text" placeholder="e.g. Sharma" x-model="lastName" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone / WhatsApp *</label>
                            <input id="phone" type="tel" placeholder="+91 98765 43210" x-model="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input id="email" type="email" placeholder="rahul@example.com" x-model="email" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">Project City / Location *</label>
                            <select id="city" x-model="city" required>
                                <option value="Bangalore">Bangalore (Karnataka)</option>
                                <option value="Trichy">Trichy (Tamil Nadu)</option>
                                <option value="Chennai">Chennai (Tamil Nadu)</option>
                                <option value="Other South Indian Location">Other South Indian Location</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="service">Service Required *</label>
                            <select id="service" x-model="service" required>
                                <option value="Luxury Villa Architecture">Luxury Villa Architecture &amp; Elevation</option>
                                <option value="Interior Design & Styling">Interior Design &amp; Bespoke Joinery</option>
                                <option value="3D ArchViz & 4K Walkthrough">3D ArchViz &amp; 4K Cinematic Walkthrough</option>
                                <option value="Advanced Services (VR & Unreal Engine Visualization)">Advanced Services: VR &amp; Unreal Engine Visualization</option>
                                <option value="2D Technical Drawings & Statutory Approvals">2D Architectural Drawings &amp; Statutory Approvals</option>
                                <option value="Masterplan Layout & Township">Masterplan Layout &amp; Commercial Visuals</option>
                                <option value="Full Turnkey Design (Architecture + Interiors)">Full Turnkey Design (Architecture + Interiors)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="area">Estimated Project Scale / Built-Up Area</label>
                        <select id="area" x-model="area">
                            <option value="Under 3,000 sq.ft">Compact Luxury (Under 3,000 sq.ft)</option>
                            <option value="3,000 – 6,000 sq.ft">Mid-Scale Villa / Residence (3,000 – 6,000 sq.ft)</option>
                            <option value="6,000 – 15,000 sq.ft">Grand Estate / Compound (6,000 – 15,000 sq.ft)</option>
                            <option value="15,000+ sq.ft / Commercial Township">Commercial Complex / Master Layout (15,000+ sq.ft)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Project Vision / Site Notes (Optional)</label>
                        <textarea id="message" rows="4" placeholder="Tell us about your plot orientation, timeline, architectural preferences, or key milestones..." x-model="message"></textarea>
                    </div>
                    <div class="form-action-group">
                        <button type="submit" class="btn-whatsapp-submit">
                            <span>Send Inquiry via WhatsApp →</span>
                        </button>
                        <button type="button" class="btn-email-fallback" @click="sendEmail()">
                            <span>Prefer Email? Submit via Email ↗</span>
                        </button>
                    </div>
                    <p class="form-privacy-note">
                        <span aria-hidden="true">🔒 </span>We respect your confidentiality. Architectural blueprints and project files are never shared with third parties.
                    </p>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
