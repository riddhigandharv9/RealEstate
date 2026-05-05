@extends('website.layout.structure')

@section('title', 'Login - RentNest')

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
        max-width: 900px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border);
    }

    .auth-image {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)),
                    url('https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
        padding: 60px;
        color: var(--white);
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }

    .auth-image h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 16px;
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

    .auth-options {
        display: flex;
        justify-content: space-between;
        margin-bottom: 24px;
        font-size: 0.875rem;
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

    @media (max-width: 900px) {
        .auth-card { grid-template-columns: 1fr; max-width: 450px; }
        .auth-image { display: none; }
    }
</style>
@endpush

@section('content')
<div class="auth-page">
    <div class="container" style="display: flex; justify-content: center;">
        <div class="auth-card">
            <div class="auth-image">
                <i class="fa-solid fa-house-circle-check" style="font-size: 4rem; margin-bottom: 24px; color: var(--primary);"></i>
                <h2>Welcome Back</h2>
                <p>Login to your account to continue your property search and manage your listings.</p>
            </div>
            
            <div class="auth-form-container">
                <h2>Login</h2>
                <p>Welcome back! Please enter your details.</p>
                
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    @if ($errors->any())
                        <div style="background: #FEE2E2; color: #DC2626; padding: 12px 16px; border-radius: var(--radius-sm); margin-bottom: 24px; font-size: 0.875rem;">
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fa-solid fa-circle-exclamation" style="margin-right: 6px;"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    
                    <div class="auth-options">
                        <label style="display: flex; align-items: center; gap: 8px; color: var(--text-light); cursor: pointer;">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="#" style="color: var(--primary); font-weight: 500;">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full" style="padding: 16px;">Login to Account</button>
                    
                    <div class="form-footer">
                        Don't have an account? <a href="{{ route('signup') }}">Sign up for free</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
