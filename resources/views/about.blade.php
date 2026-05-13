@extends('layouts.app')

@section('title', 'About Us - FindMunaUkri')

@section('content')
<section class="hero" style="padding: 4rem 0;">
    <div class="container">
        <h1 style="text-align: center; font-size: 3rem; font-weight: 800; margin-bottom: 2rem;">About FindMunaUkri</h1>
        <p style="text-align: center; font-size: 1.2rem; color: var(--text-secondary); max-width: 800px; margin: 0 auto 3rem;">
            FindMunaUkri is India's leading career platform, connecting job seekers with top opportunities while fostering a supportive community for interview preparation and professional growth.
        </p>
    </div>
</section>

<div class="container section">
    <div class="cards-grid">
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-bullseye"></i></div>
            <h3>Our Mission</h3>
            <p>To empower every job seeker with the tools, community, and opportunities needed to land their dream job.</p>
        </div>
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-users"></i></div>
            <h3>Our Community</h3>
            <p>Over 20,000 active members sharing referrals, insights, and support in a collaborative environment.</p>
        </div>
        <div class="feature-card">
            <div class="card-icon"><i class="fas fa-lightbulb"></i></div>
            <h3>Our Vision</h3>
            <p>To revolutionize career development through AI-driven tools and expert-led sessions.</p>
        </div>
    </div>
</div>

<div class="container" style="text-align: center; margin: 4rem 0;">
    <h2 style="font-size: 2rem; margin-bottom: 1rem;">Join Us Today</h2>
    <p style="color: var(--text-secondary); margin-bottom: 2rem;">Start your journey towards career success.</p>
    <button class="btn-primary" onclick="alert('Redirecting to registration...')">Get Started</button>
</div>
@endsection

@push('scripts')
<script>
    console.log('About Us Page Loaded');
</script>
@endpush