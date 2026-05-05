<!-- Login Modal -->
<div id="userLoginModal" class="modal">
    <div class="modal-content auth-modal">
        <span class="close-modal" id="closeUserLoginModal">&times;</span>
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Login to your account to manage properties and wishlist.</p>
        </div>
        <form id="laravelLoginForm" method="POST" action="{{ route('login.post') }}" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="userLoginEmail">Email Address</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="userLoginEmail" name="email" placeholder="name@example.com" required>
                </div>
            </div>
            <div class="form-group">
                <label for="userLoginPassword">Password</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="userLoginPassword" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <div class="auth-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="#" class="forgot-pass">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Login to Account</button>
        </form>
        <div class="auth-footer">
            <p>Don't have an account? <a href="#" id="switchToSignUp">Create account</a></p>
            <p style="margin-top: 10px; font-size: 0.8rem; opacity: 0.7;">Or visit our <a href="{{ route('signup') }}">Dedicated Sign Up Page</a></p>
        </div>
    </div>
</div>

<!-- Sign Up Modal -->
<div id="userSignUpModal" class="modal">
    <div class="modal-content auth-modal">
        <span class="close-modal" id="closeUserSignUpModal">&times;</span>
        <div class="auth-header">
            <h2>Create Account</h2>
            <p>Join RentNest to find your perfect home today.</p>
        </div>
        <form id="laravelSignUpForm" method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="userSignUpName">Full Name</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="userSignUpName" name="name" placeholder="John Doe" required>
                </div>
            </div>
            <div class="form-group">
                <label for="userSignUpEmail">Email Address</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="userSignUpEmail" name="email" placeholder="name@example.com" required>
                </div>
            </div>
            <div class="form-group">
                <label for="userSignUpCountry">Country</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-globe"></i>
                    <select id="userSignUpCountry" name="country" required style="width: 100%; padding: 12px 12px 12px 48px; border: 1px solid var(--border); border-radius: var(--radius-sm); appearance: none; background: #F8FAFC;">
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
                <label for="userSignUpPassword">Password</label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="userSignUpPassword" name="password" placeholder="Minimum 8 characters" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create Account</button>
        </form>
        <div class="auth-footer">
            <p>Already have an account? <a href="#" id="switchToLogin">Login here</a></p>
            <p style="margin-top: 10px; font-size: 0.8rem; opacity: 0.7;">Or visit our <a href="{{ route('login') }}">Dedicated Login Page</a></p>
        </div>
    </div>
</div>

<style>
    .auth-modal {
        max-width: 480px !important;
        padding: 0 !important;
        overflow: hidden;
    }
    .auth-header {
        background: var(--primary-light);
        padding: 40px;
        text-align: center;
    }
    .auth-header h2 {
        color: var(--primary);
        font-size: 2rem;
        margin-bottom: 8px;
    }
    .auth-header p {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    .auth-form {
        padding: 40px;
    }
    .input-icon-wrapper {
        position: relative;
    }
    .input-icon-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }
    .input-icon-wrapper input {
        padding-left: 48px !important;
    }
    .auth-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        font-size: 0.875rem;
    }
    .remember-me {
        color: var(--text-light);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .forgot-pass {
        color: var(--primary);
        font-weight: 500;
    }
    .auth-footer {
        padding: 0 40px 40px;
        text-align: center;
        border-top: 1px solid var(--border);
        padding-top: 24px;
    }
    .auth-footer p {
        margin-bottom: 0;
        color: var(--text-light);
    }
    .auth-footer a {
        color: var(--primary);
        font-weight: 600;
    }
</style>
