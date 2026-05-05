<!-- Navigation -->
<nav class="navbar {{ !request()->routeIs('home') ? 'navbar-internal' : '' }}">
    <div class="container nav-content">
        <a href="{{ route('home') }}" class="logo">
            <i class="fa-solid fa-house-chimney"></i> Rent<span>Nest</span>
        </a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('properties') }}"
                    class="{{ request()->routeIs('properties') ? 'active' : '' }}">Properties</a></li>
            <li><a href="{{ route('agents') }}" class="{{ request()->routeIs('agents') ? 'active' : '' }}">Agents</a>
            </li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
            </li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </li>
        </ul>
        <div class="nav-actions" style="display: flex; align-items: center; gap: 16px;">
            @auth
                <span class="user-greeting" style="font-weight: 500; display: flex; align-items: center;">Hello,
                    {{ Auth::user()->name }}</span>
                <form action="/logout" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding: 8px 16px;">Logout</button>
                </form>
                <a href="{{ route('wishlist') }}" class="btn btn-primary" style="padding: 8px 16px;">Wishlist</a>
            @else
                <a href="#" class="btn btn-outline" id="userLoginBtn">Login</a>
                <a href="#" class="btn btn-primary" id="userSignUpBtn">Sign Up</a>
            @endauth
        </div>
        <button class="mobile-menu-btn"><i class="fa-solid fa-bars"></i></button>
    </div>
</nav>