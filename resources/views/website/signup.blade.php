@extends('website.layout.structure')

@section('title', 'Create Account - RentNest')

@push('styles')
<style>
    .auth-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 100px 0;
        background: var(--bg);
    }

    .auth-card {
        background: var(--white);
        width: 100%;
        max-width: 1000px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border);
    }

    .auth-image {
        background: linear-gradient(rgba(79, 70, 229, 0.8), rgba(15, 23, 42, 0.9)),
                    url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
        padding: 60px;
        color: var(--white);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .auth-image h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
    }

    .auth-image p {
        font-size: 1.125rem;
        opacity: 0.9;
        margin-bottom: 40px;
        line-height: 1.6;
    }

    .auth-features {
        list-style: none;
        padding: 0;
    }

    .auth-features li {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        font-size: 1rem;
    }

    .auth-features i {
        color: var(--secondary);
    }

    .auth-form-container {
        padding: 60px;
    }

    .auth-form-container h2 {
        font-size: 2rem;
        color: var(--dark);
        margin-bottom: 12px;
    }

    .auth-form-container p {
        color: var(--text-light);
        margin-bottom: 32px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    .input-wrapper input {
        width: 100%;
        padding: 14px 16px 14px 48px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-family: inherit;
        font-size: 1rem;
        outline: none;
        transition: var(--transition);
        background: #F8FAFC;
    }

    .input-wrapper input:focus {
        border-color: var(--primary);
        background: var(--white);
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .form-footer {
        text-align: center;
        margin-top: 32px;
        color: var(--text-light);
        font-size: 0.95rem;
    }

    .form-footer a {
        color: var(--primary);
        font-weight: 600;
    }

    @media (max-width: 991px) {
        .auth-card { grid-template-columns: 1fr; max-width: 500px; }
        .auth-image { display: none; }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="container" style="display: flex; justify-content: center;">
        <div class="auth-card">
            <div class="auth-image">
                <h2>Find Your Perfect Home with RentNest.</h2>
                <p>Join over 25,000+ users who have found their dream spaces through our platform.</p>
                
                <ul class="auth-features">
                    <li><i class="fa-solid fa-circle-check"></i> Personalized property matching</li>
                    <li><i class="fa-solid fa-circle-check"></i> Direct contact with owners</li>
                    <li><i class="fa-solid fa-circle-check"></i> Verified listing certificates</li>
                    <li><i class="fa-solid fa-circle-check"></i> Ad-free browsing experience</li>
                </ul>
            </div>
            
            <div class="auth-form-container">
                <h2>Create Account</h2>
                <p>Welcome! Let's get your profile set up.</p>
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label>Full Name</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="name" placeholder="e.g. John Doe" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" placeholder="john@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone"></i>
                            <input type="tel" name="phone" placeholder="+1 234 567 8900" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Country</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-globe"></i>
                            <select name="country" required style="width: 100%; padding: 14px 16px 14px 48px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-family: inherit; font-size: 1rem; outline: none; transition: var(--transition); background: #F8FAFC; appearance: none;">
                                <option value="" disabled selected>Select your country</option>
                                <option value="IN">India</option>
                                <option value="US">United States</option>
                                <option value="UK">United Kingdom</option>
                                <option value="CA">Canada</option>
                                <option value="AU">Australia</option>
                                <option value="AE">United Arab Emirates</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" placeholder="Create a strong password" required>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 24px;">
                        <label class="remember-me" style="display: flex; align-items: flex-start; gap: 12px; font-size: 0.875rem; color: var(--text-light); cursor: pointer;">
                            <input type="checkbox" required style="margin-top: 4px;">
                            <span>I agree to the <a href="#" style="color: var(--primary);">Terms of Service</a> and <a href="#" style="color: var(--primary);">Privacy Policy</a>.</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full" style="padding: 16px;">Create My Account</button>
                    
                    <div class="form-footer">
                        Already have an account? <a href="#">Login here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
