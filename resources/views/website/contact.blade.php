
@extends('website.layout.structure')

@section('title', 'Contact Us - RentNest')
@section('description', 'Get in touch with RentNest. Contact our team for property inquiries, support, and more information.')

@push('styles')
<style>
    .contact-hero {
        position: relative;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        text-align: center;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%),
                    url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1600&h=400&fit=crop') center/cover no-repeat;
        background-attachment: fixed;
    }

    .contact-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        padding: 0 24px;
    }

    .contact-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }

    .contact-hero p {
        font-size: 1.125rem;
        opacity: 0.9;
    }

    .contact-section {
        padding: 100px 0;
        background-color: var(--bg);
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 60px;
        background: var(--white);
        padding: 60px;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border);
    }

    .contact-info h2 {
        font-size: 2rem;
        color: var(--dark);
        margin-bottom: 24px;
    }

    .contact-info p {
        color: var(--text-light);
        margin-bottom: 40px;
        line-height: 1.8;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 32px;
    }

    .info-icon {
        width: 52px;
        height: 52px;
        background: var(--primary-light);
        color: var(--primary);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .info-text h4 {
        font-size: 1.125rem;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .info-text p {
        font-size: 0.95rem;
        color: var(--text-light);
        margin-bottom: 0;
    }

    .contact-form h2 {
        font-size: 2rem;
        color: var(--dark);
        margin-bottom: 32px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .form-group input, 
    .form-group textarea {
        width: 100%;
        padding: 14px 16px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-family: inherit;
        font-size: 1rem;
        outline: none;
        transition: var(--transition);
        background: #F8FAFC;
    }

    .form-group input:focus, 
    .form-group textarea:focus {
        border-color: var(--primary);
        background: var(--white);
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .form-group textarea {
        height: 150px;
        resize: vertical;
    }

    .social-links {
        display: flex;
        gap: 16px;
        margin-top: 40px;
    }

    .social-links a {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--bg);
        color: var(--dark);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        border: 1px solid var(--border);
    }

    .social-links a:hover {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
        transform: translateY(-3px);
    }

    @media (max-width: 1024px) {
        .contact-grid { grid-template-columns: 1fr; gap: 40px; padding: 40px; }
    }

    @media (max-width: 640px) {
        .form-grid { grid-template-columns: 1fr; }
        .contact-hero h1 { font-size: 2.5rem; }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="contact-hero">
        <div class="contact-hero-content">
            <h1>Get in Touch</h1>
            <p>Have questions about a property or our services? We're here to help you every step of the way.</p>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Info -->
                <div class="contact-info">
                    <h2>Contact Information</h2>
                    <p>Contact us through any of these channels or visit our office. We usually respond within 24 hours.</p>
                    
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="info-text">
                            <h4>Our Location</h4>
                            <p>123 RentNest Avenue, SG Highway<br>Ahmedabad, Gujarat 380054</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="info-text">
                            <h4>Email Address</h4>
                            <p>support@rentnest.com<br>contact@rentnest.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="info-text">
                            <h4>Phone Number</h4>
                            <p>+91 (987) 654-3210<br>+91 (123) 456-7890</p>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form">
                    <h2>Send a Message</h2>
                    <form id="contactForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" placeholder="John" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" placeholder="Doe" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Email Address</label>
                                <input type="email" placeholder="john@example.com" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Subject</label>
                                <input type="text" placeholder="Topic of inquiry" required>
                            </div>
                            <div class="form-group full-width">
                                <label>Your Message</label>
                                <textarea placeholder="Tell us more about your requirements..." required></textarea>
                            </div>
                            <div class="form-group full-width">
                                <button type="submit" class="btn btn-primary btn-full" style="padding: 16px;">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section" style="height: 450px; width: 100%; background: #e2e8f0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: var(--text-light);">
            <i class="fa-solid fa-map-location-dot" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.5;"></i>
            <p>Interactive Map Placeholder<br><span style="font-size: 0.875rem;">(Google Maps API integration suggested here)</span></p>
        </div>
        <!-- Real map would be an iframe here -->
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117506.7845347265!2d72.43936651817757!3d23.02018228308332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e848aba5bd449%3A0x4fccd1170affdfca!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1684343123456!5m2!1sen!2sin" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </section>
@endsection

@push('scripts')
<script>
    document.getElementById('contactForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Visual feedback
        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Sending...';
        btn.disabled = true;
        
        setTimeout(() => {
            alert('Thank you! Your message has been sent successfully. We will get back to you shortly.');
            btn.innerHTML = originalText;
            btn.disabled = false;
            this.reset();
        }, 1500);
    });
</script>
@endpush

