
@extends('website.layout.structure')

@section('title', 'RentNest - Find Your Perfect Rental Property')
@section('description', 'Discover amazing rental properties in India. Find apartments, houses, and commercial spaces for rent in Ahmedabad, Surat, Mumbai and more cities')

@section('content')
<!-- Hero Section -->
    <header class="hero">
        <div class="hero-bg">
            <div class="hero-overlay"></div>
            <img src="{{ asset('website/images/home-hero.png') }}" alt="Modern House Exterior">
        </div>
        <div class="container hero-content">
            <span class="badge">Smart Property Rental</span>
            <h1>Find Your Dream <br> <span class="highlight">Space Today.</span></h1>
            <p>Discover hand-picked apartments, houses, and commercial spaces tailored for modern living. Explore our
                intelligent filtering system.</p>

            <!-- Search Bar / Filter -->
            <div class="search-bar">
                <div class="search-item">
                    <label>Location</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-location-dot"></i>
                        <input type="text" id="filterLocation" placeholder="Enter city or zip code">
                    </div>
                </div>
                <div class="search-divider"></div>
                <div class="search-item">
                    <label>Property Type</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-building"></i>
                        <select id="filterType">
                            <option value="all">All Types</option>
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="commercial">Commercial</option>
                        </select>
                    </div>
                </div>
                <div class="search-divider"></div>
                <div class="search-item">
                    <label>Max Price</label>
                    <div class="input-with-icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                        <select id="filterPrice">
                            <option value="any">Any Price</option>
                            <option value="50000">Up to ₹50,000</option>
                            <option value="100000">Up to ₹1,00,000</option>
                            <option value="250000">Up to ₹2,50,000</option>
                            <option value="500000">Up to ₹5,00,000</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary search-btn" id="searchBtn">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
            </div>
        </div>
    </header>

    <!-- Categories Section -->
    <section class="categories-section" style="padding: 60px 0; background-color: var(--bg);">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 40px;">
                <h2>Browse by Category</h2>
                <p>Explore properties based on your preferred type</p>
            </div>
            <div style="display: flex; gap: 24px; justify-content: center; flex-wrap: wrap;">
                @forelse($categories as $category)
                <div style="background: var(--white); padding: 24px 32px; border-radius: 12px; text-align: center; box-shadow: var(--shadow-sm); min-width: 160px; cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="{{ $category->icon ?? 'fa-solid fa-building' }}" style="font-size: 2rem; color: var(--primary); margin-bottom: 16px;"></i>
                    <h3 style="font-size: 1.1rem; color: var(--dark); margin: 0;">{{ $category->name }}</h3>
                </div>
                @empty
                <p>No categories found.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section id="properties" class="properties-section">
        <div class="container">
            <div class="section-header">
                <h2>Featured Properties</h2>
                <p style="max-width: 800px; margin: 0 auto; line-height: 1.8;">Explore some of the best rental properties available right now. From modern apartments in Ahmedabad to luxury villas in Surat and commercial office spaces in Mumbai, we offer a wide range of options to suit every need and budget. Each listing includes detailed information, images, pricing, and location to help you make the right decision.</p>
            </div>

            <div class="property-grid" id="propertyGrid" style="gap: 40px;">
                @forelse($properties as $property)
                <div class="property-card">
                    <div class="property-img">
                        <span class="property-tag {{ $property->rent_or_sale }}">For {{ ucfirst($property->rent_or_sale) }}</span>
                        <button class="like-btn {{ in_array($property->id, $wishlistIds) ? 'liked' : '' }}" onclick="toggleWishlist({{ $property->id }}, this)">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                        <img src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $property->title }}">
                    </div>
                    <div class="property-content">
                        <div class="property-price">₹{{ number_format($property->price) }}{{ $property->rent_or_sale == 'rent' ? '/month' : '' }}</div>
                        <h3 class="property-title">{{ $property->title }}</h3>
                        <div class="property-location"><i class="fa-solid fa-location-dot"></i> {{ $property->location ?? $property->city ?? 'Location not available' }}</div>
                        <div class="property-features">
                            <div class="feature"><i class="fa-solid fa-bed"></i> {{ $property->beds }} Bed</div>
                            <div class="feature"><i class="fa-solid fa-bath"></i> {{ $property->baths }} Bath</div>
                            <div class="feature"><i class="fa-solid fa-vector-square"></i> {{ $property->sqft }} sqft</div>
                        </div>
                        <div class="property-footer">
                            <div class="owner">
                                <img src="{{ $property->agent['avatar'] ?? '/website/images/default-avatar.png' }}" alt="{{ $property->agent['name'] ?? 'Owner' }}">
                                <div class="owner-info">
                                    <h4>{{ $property->agent['name'] ?? 'Owner' }}</h4>
                                    <p>{{ $property->agent['role'] ?? 'Agent' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('property-details', $property->id) }}" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.875rem;">View</a>
                        </div>
                    </div>
                </div>
                @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <h3>No featured properties found.</h3>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" style="padding: 100px 0; background-color: var(--white);">
        <div class="container">
            <div class="section-header">
                <h2>How It Works</h2>
                <p style="max-width: 800px; margin: 0 auto; line-height: 1.8;">Finding a property on RentNest is simple. The entire process is designed to save your time and effort.</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px; text-align: center;">
                <div style="padding: 24px;">
                    <div style="width: 64px; height: 64px; background: var(--primary); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 24px; box-shadow: var(--shadow-md);">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 style="margin-bottom: 16px; color: var(--dark);">1. Search Properties</h3>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Start by searching for properties based on your location, price, and type preferences.</p>
                </div>
                <div style="padding: 24px;">
                    <div style="width: 64px; height: 64px; background: var(--primary); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 24px; box-shadow: var(--shadow-md);">
                        <i class="fa-regular fa-bookmark"></i>
                    </div>
                    <h3 style="margin-bottom: 16px; color: var(--dark);">2. Browse & Save</h3>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Browse through verified listings and securely save the ones you like for later review.</p>
                </div>
                <div style="padding: 24px;">
                    <div style="width: 64px; height: 64px; background: var(--primary); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 24px; box-shadow: var(--shadow-md);">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <h3 style="margin-bottom: 16px; color: var(--dark);">3. Contact & Finalize</h3>
                    <p style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6;">Contact property owners directly for more details quickly, and finalize your rental easily.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" style="padding: 80px 0; background-color: var(--bg);">
        <div class="container text-center" style="max-width: 800px; margin: 0 auto; text-align: center;">
            <i class="fa-solid fa-quote-left" style="font-size: 3rem; color: #CBD5E1; margin-bottom: 24px;"></i>
            <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 24px;">What Our Users Say</h2>
            <p style="font-size: 1.125rem; color: var(--text); line-height: 1.8; font-style: italic;">
                "Users love the simplicity and efficiency of RentNest. Many have found their perfect homes within days, while property owners have successfully rented out their spaces faster than ever. RentNest continues to provide a reliable and user-friendly experience for everyone."
            </p>
            <div style="margin-top: 32px;">
                <div style="display: flex; gap: 4px; justify-content: center; color: #F59E0B; margin-bottom: 8px; font-size: 1.25rem;">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <span style="font-weight: 600; color: var(--dark); text-transform: uppercase; letter-spacing: 1px; font-size: 0.875rem;">Highly Rated by Renters & Owners</span>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" style="padding: 80px 0; background: linear-gradient(135deg, var(--primary), var(--primary-hover)); color: var(--white); text-align: center;">
        <div class="container" style="max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 3rem; margin-bottom: 16px;">Get Started Today</h2>
            <p style="font-size: 1.125rem; margin-bottom: 40px; opacity: 0.9; line-height: 1.6;">Join RentNest today and explore the easiest way to find or list rental properties. Your perfect home is just a few clicks away.</p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="properties.html" class="btn" style="background: var(--white); color: var(--primary); padding: 16px 32px; font-size: 1.125rem;">Explore Properties</a>
                <a href="add-property.html" class="btn btn-outline" style="border-color: rgba(255,255,255,0.4); color: var(--white); padding: 16px 32px; font-size: 1.125rem;">List Your Property</a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        window.properties = @json($properties);

        function toggleWishlist(propertyId, btn) {
            const url = "{{ route('toggle-wishlist', ':id') }}".replace(':id', propertyId);
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.status === 401) {
                    alert('Please login to manage your wishlist.');
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data) {
                    if (data.status === 'added') {
                        btn.classList.add('liked');
                    } else if (data.status === 'removed') {
                        btn.classList.remove('liked');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
    <script src="/website/js/script.js"></script>
@endpush