@extends('layouts.app')

@section('title', 'Contact Us - FindMunaUkri')

@section('content')
<section class="hero" style="padding: 4rem 0;">
    <div class="container">
        <h1 style="text-align: center; font-size: 3rem; font-weight: 800; margin-bottom: 2rem;">Contact Us</h1>
        <p style="text-align: center; font-size: 1.2rem; color: var(--text-secondary); max-width: 800px; margin: 0 auto 3rem;">
            Have questions or need support? Reach out to us. We're here to help you succeed in your career journey.
        </p>
    </div>
</section>

<div class="container section">
    <div class="cards-grid">
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-envelope"></i></div>
            <h3>Email Us</h3>
            <p>support@findmunaukri.in</p>
            <p>Get in touch for general inquiries.</p>
        </div>
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-phone"></i></div>
            <h3>Call Us</h3>
            <p>+91 12345 67890</p>
            <p>Mon-Fri, 9 AM - 6 PM IST</p>
        </div>
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
            <h3>Visit Us</h3>
            <p>123 Career Street, Tech City, India</p>
            <p>Find us for in-person support.</p>
        </div>
    </div>
</div>

<div class="container" style="text-align: center; margin: 4rem 0;">
    <h2 style="font-size: 2rem; margin-bottom: 1rem;">Send a Message</h2>
    <form style="max-width: 600px; margin: 0 auto; text-align: left;">
        <input type="text" placeholder="Your Name" style="width: 100%; padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--border-light); border-radius: 0.5rem; background: var(--card-bg); color: var(--text-primary);">
        <input type="email" placeholder="Your Email" style="width: 100%; padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--border-light); border-radius: 0.5rem; background: var(--card-bg); color: var(--text-primary);">
        <textarea placeholder="Your Message" rows="5" style="width: 100%; padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--border-light); border-radius: 0.5rem; background: var(--card-bg); color: var(--text-primary);"></textarea>
        <button type="submit" class="btn-primary" style="width: 100%;">Send Message</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    console.log('Contact Us Page Loaded');
</script>
@endpush