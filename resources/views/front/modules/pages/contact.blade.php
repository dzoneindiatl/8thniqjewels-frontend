@extends('front.layouts.app')
@section('content')
<style>
    .banner-statistic-one.bg-white:has(.promises_items){display:none;}
</style>
<!-- Contact Us Hero Banner -->
<section class="about-hero-banner contact-hero-banner" style="background-image: url('{{ asset('assets/front/8thniqjewells/assets/img/slider/slide-2.jpg') }}');">
    <div class="container">
        <div class="about-hero-inner">
            <nav class="about-breadcrumb" aria-label="breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <span>Contact Us</span>
            </nav>
            <span class="about-kicker">JAIPUR ATELIER &amp; CONCIERGE</span>
            <h1 class="about-hero-title">Connect With 8thniq Jewells</h1>
            <p class="about-hero-subtitle">Have a question about our handcrafted silver Jadau pieces, bridal consultations, or bespoke Meenakari customisations? Our specialists are here to assist you.</p>
        </div>
    </div>
</section>

<!-- Main Contact Split Showcase -->
<section class="contact-showcase-section">
    <div class="container">
        <div class="contact-split-grid">
            <!-- Dark Obsidian Contact Info Panel -->
            <aside class="contact-info-panel">
                <span class="contact-panel-eyebrow">Reach Our Atelier</span>
                <h2>Personalised Service, Rooted in Heritage</h2>
                <p class="contact-panel-intro">Visit our Jaipur studio or connect directly with our jewellery advisors for sizing, styling, custom colour palettes, and order guidance.</p>

                <div class="contact-detail-list">
                    <div class="contact-detail-item">
                        <div class="contact-icon-badge">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-detail-copy">
                            <span>Showroom &amp; Studio</span>
                            <strong>Tilak Nagar, Jaipur, Rajasthan</strong>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-icon-badge">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-detail-copy">
                            <span>Speak With Us</span>
                            <a href="tel:+919799395686">+91 97993 95686</a>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-icon-badge">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-detail-copy">
                            <span>Email Concierge</span>
                            <a href="mailto:8thniqjewells@gmail.com">8thniqjewells@gmail.com</a>
                            <a href="mailto:info@8thniqjewells.com">info@8thniqjewells.com</a>
                        </div>
                    </div>

                    <div class="contact-detail-item">
                        <div class="contact-icon-badge">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="contact-detail-copy">
                            <span>Instant Bridal Concierge</span>
                            <a href="https://wa.me/919929095686" target="_blank" rel="noopener">Chat on WhatsApp (+91 99290 95686)</a>
                        </div>
                    </div>
                </div>

                <div class="contact-panel-cta">
                    <a class="about-btn-primary" href="https://wa.me/919929095686" target="_blank" rel="noopener">
                        Book Private Consultation <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </aside>

            <!-- Clean Ivory Contact Form Card -->
            <div class="contact-form-card">
                <div class="contact-form-head">
                    <span class="about-section-eyebrow">Send Us a Message</span>
                    <h2>Get In Touch</h2>
                    <p>Share your enquiry details below and our team will respond promptly with personalised guidance.</p>
                </div>

                <form id="contactForm" action="{{ route('contact') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Please check the form:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Thank you!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="contact-form-grid">
                        <div class="contact-field">
                            <label for="contactName">Full Name <span>*</span></label>
                            <input id="contactName" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required />
                        </div>
                        <div class="contact-field">
                            <label for="contactEmail">Email Address <span>*</span></label>
                            <input id="contactEmail" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required />
                        </div>
                        <div class="contact-field">
                            <label for="contactPhone">Phone Number <span>*</span></label>
                            <input id="contactPhone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="10" placeholder="10-digit mobile number" required />
                        </div>
                        <div class="contact-field">
                            <label for="contactSubject">Subject <span>*</span></label>
                            <input id="contactSubject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Bridal enquiry, customisation, order..." required />
                        </div>
                        <div class="contact-field contact-field-full">
                            <label for="contactMessage">Message <span>*</span></label>
                            <textarea id="contactMessage" name="message" rows="5" placeholder="Tell us about the piece, occasion, or customisation you are looking for..." required>{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <div class="contact-submit-row">
                        <button class="contact-submit-btn" type="submit">
                            Send Message <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Concierge Assistance Highlights -->
<section class="contact-help-section">
    <div class="container">
        <div class="contact-help-grid">
            <div class="contact-help-card">
                <div class="contact-help-icon"><i class="fa-regular fa-gem"></i></div>
                <h3>Bridal Trousseau Curation</h3>
                <p>Pair handcrafted Jadau chokers, chandbalis, and kadas customised in glass Meenakari hues tailored to your wedding look.</p>
            </div>
            <div class="contact-help-card">
                <div class="contact-help-icon"><i class="fa-solid fa-rotate"></i></div>
                <h3>Repolish &amp; 50% Buyback</h3>
                <p>Dedicated lifetime care support for jewellery repolishing, stone upkeep, and transparent 50% anytime buyback assistance.</p>
            </div>
            <div class="contact-help-card">
                <div class="contact-help-icon"><i class="fa-solid fa-video"></i></div>
                <h3>In-Store &amp; Video Consultations</h3>
                <p>Book a private one-on-one session at our Tilak Nagar, Jaipur studio or connect over video call from anywhere in the world.</p>
            </div>
        </div>
    </div>
</section>

<!-- Framed Map Showcase -->
<section class="contact-map-section">
    <div class="container">
        <div class="contact-map-head">
            <div>
                <span class="about-section-eyebrow">Find Us</span>
                <h2 class="heading-title text-black">Visit Our Jaipur Showroom</h2>
            </div>
            <a class="contact-directions-btn" href="https://maps.google.com/?q=Tilak+Nagar,+Jaipur,+Rajasthan" target="_blank" rel="noopener">
                Open in Google Maps <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="contact-map-frame">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d56978.75623519551!2d75.825641!3d26.802643!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396dc98e1f33788b%3A0x9a2730f2d96e4e45!2sPratap%20Nagar%2C%20Jaipur%2C%20Rajasthan!5e0!3m2!1sen!2sin!4v1691234498643!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</section>

@endsection
