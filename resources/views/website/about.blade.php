
@extends('website.layout.structure')

@section('title', 'About Us - RentNest')
@section('description', 'Learn about RentNest - your smart platform for buying, selling, or renting properties without hassle')

@push('styles')
<style>
    /* About Page Specific Styles */
    .about-hero {
        position: relative;
        height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        text-align: center;
        background: url('{{ asset("website/images/about-hero.png") }}') center/cover no-repeat;
        margin-bottom: 60px;
    }

    .about-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.5));
    }

    .about-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        padding: 0 24px;
    }

    .about-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }

    .about-hero p {
        font-size: 1.25rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    .section-py {
        padding: 100px 0;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .about-image-stack {
        position: relative;
    }

    .about-image-stack img {
        width: 100%;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
    }

    .experience-badge {
        position: absolute;
        bottom: -30px;
        right: -30px;
        background: var(--primary);
        color: var(--white);
        padding: 30px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        text-align: center;
    }

    .experience-badge .years {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
    }

    .experience-badge .text {
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
    }

    .stats-section {
        background: var(--dark);
        color: var(--white);
        padding: 80px 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        display: block;
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 0.15em;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 50px;
    }

    .value-card {
        background: var(--white);
        padding: 40px;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        transition: var(--transition);
        text-align: center;
    }

    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .value-icon {
        width: 64px;
        height: 64px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 1.5rem;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-top: 50px;
    }

    .team-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border);
        transition: var(--transition);
    }

    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .team-img {
        height: 300px;
        overflow: hidden;
    }

    .team-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .team-info {
        padding: 24px;
        text-align: center;
    }

    .team-info h4 {
        font-size: 1.25rem;
        margin-bottom: 4px;
    }

    .team-info p {
        color: var(--text-light);
        font-size: 0.875rem;
        margin-bottom: 16px;
    }

    .team-social {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .team-social a {
        color: var(--text-light);
        transition: var(--transition);
    }

    .team-social a:hover {
        color: var(--primary);
    }

    .cta-section {
        background: var(--primary);
        padding: 80px 0;
        text-align: center;
        color: var(--white);
    }

    .cta-content h2 {
        font-size: 2.5rem;
        margin-bottom: 24px;
    }

    .btn-white {
        background: var(--white);
        color: var(--primary);
    }

    .btn-white:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }

    @media (max-width: 991px) {
        .grid-2 { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .values-grid { grid-template-columns: repeat(2, 1fr); }
        .team-grid { grid-template-columns: repeat(2, 1fr); }
        .about-hero h1 { font-size: 2.5rem; }
    }

    @media (max-width: 576px) {
        .stats-grid { grid-template-columns: 1fr; }
        .values-grid { grid-template-columns: 1fr; }
        .team-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="about-hero">
        <div class="about-hero-content">
            <h1>Redefining the Future of Real Estate</h1>
            <p>We combine technology with human expertise to create the most seamless property experience in the market.</p>
        </div>
    </div>

    <!-- Company Story -->
    <section class="section-py container">
        <div class="grid-2">
            <div class="about-image-stack">
                <img src="{{ asset('website/images/about-team.png') }}" alt="Our Team Collaboration">
                <div class="experience-badge">
                    <span class="years">12+</span>
                    <span class="text">Years of Trust</span>
                </div>
            </div>
            <div class="about-text">
                <span class="badge" style="color: var(--primary); border-color: var(--primary); background: var(--primary-light);">Our Story</span>
                <h2 style="font-size: 2.5rem; margin-top: 16px; margin-bottom: 24px; color: var(--dark);">Building Homes, Fulfilling Dreams</h2>
                <p style="margin-bottom: 20px;">
                    Founded in 2012, RentNest started with a simple vision: to make property rental transparent and accessible for everyone. Today, we've grown into a comprehensive platform that handles everything from luxury sales to small-scale rentals.
                </p>
                <p style="margin-bottom: 32px;">
                    Our team of experienced professionals handles every listing with extreme care, ensuring that what you see is what you get. We prioritize verified data and honest communication above all else.
                </p>
                <div style="display: flex; gap: 24px;">
                    <div>
                        <h4 style="color: var(--dark); margin-bottom: 8px;"><i class="fa-solid fa-check-circle" style="color: var(--secondary); margin-right: 8px;"></i> Verified listings</h4>
                        <p style="font-size: 0.875rem;">Every property is checked by our team.</p>
                    </div>
                    <div>
                        <h4 style="color: var(--dark); margin-bottom: 8px;"><i class="fa-solid fa-check-circle" style="color: var(--secondary); margin-right: 8px;"></i> No Middlemen</h4>
                        <p style="font-size: 0.875rem;">Direct contact between owners and clients.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">15k+</span>
                    <span class="stat-label">Properties Sold</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">800+</span>
                    <span class="stat-label">Verified Agents</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">25k+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">120+</span>
                    <span class="stat-label">Cities Covered</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="section-py container" style="background: #fdfdfd;">
        <div class="section-header">
            <h2>Our Core Values</h2>
            <p>The principles that guide everything we do</p>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3>Integrity First</h3>
                <p>We maintain the highest standards of professional ethics and transparent communication in every transaction.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>
                <h3>Innovation</h3>
                <p>We constantly leverage modern technology to simplify the complex world of real estate for our users.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h3>Client Success</h3>
                <p>Your satisfaction is our primary metric of success. We're not happy until you've found your perfect space.</p>
            </div>
        </div>
    </section>

    <!-- Meet Our Team -->
    <section class="section-py container">
        <div class="section-header">
            <h2>Meet Our Leadership</h2>
            <p>The experts driving the RentNest engine</p>
        </div>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-img">
                    <img src="{{ asset('website/images/team-1.png') }}" alt="Team Member 1">
                </div>
                <div class="team-info">
                    <h4>Jonathan Smith</h4>
                    <p>Founder & CEO</p>
                    <div class="team-social">
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-img">
                    <img src="{{ asset('website/images/team-2.png') }}" alt="Team Member 2">
                </div>
                <div class="team-info">
                    <h4>Sarah Williams</h4>
                    <p>Chief Operations Officer</p>
                    <div class="team-social">
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <!-- Additional members with generic placeholders if needed, but we used our generated ones -->
            <div class="team-card">
                <div class="team-img">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80" alt="Team Member 3">
                </div>
                <div class="team-info">
                    <h4>Michael Chen</h4>
                    <p>Head of Sales</p>
                    <div class="team-social">
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="team-card">
                <div class="team-img">
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=600&q=80" alt="Team Member 4">
                </div>
                <div class="team-info">
                    <h4>Elena Rodriguez</h4>
                    <p>Director of Marketing</p>
                    <div class="team-social">
                        <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="container cta-content">
            <h2>Ready to find your next home?</h2>
            <p style="margin-bottom: 32px; font-size: 1.125rem;">Join thousands of satisfied users who found their dream property through RentNest.</p>
            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="{{ route('properties') }}" class="btn btn-white">Browse Properties</a>
                <a href="{{ route('contact') }}" class="btn btn-outline" style="border-color: rgba(255,255,255,0.5); color: white;">Contact Us</a>
            </div>
        </div>
    </section>
@endsection

