@extends('layouts.app')

@section('content')
    <section class="hero-section">
        <div class="hero-overlay">
            <h2 class="hero-title">Celebrating Excellence</h2>
            <p class="hero-subtitle">A Showcase of Our Brightest Minds</p>
            <div class="hero-buttons">
                <a href="{{ url('/achievements') }}" class="btn-gold">View Achievements</a>
                <a href="{{ url('/login') }}" class="btn-white">Submit Now</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <h3 class="section-title">About This System</h3>
        <p class="section-description">
            The Wall of Fame is a digital platform to honor outstanding students who excel in competitions,
            academics, and co-curricular achievements.
        </p>
        <div class="icon-row">
            <span>🏆</span>
            <span>🎓</span>
            <span>💡</span>
        </div>
    </section>
@endsection
