
@extends('website.layout.structure')

@section('title', 'Properties - RentNest')
@section('description', 'Browse and search for properties available for rent or sale on RentNest')

@push('styles')
<style>
    .properties-hero {
        position: relative;
        height: 35vh;
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        text-align: center;
        background: url('{{ asset("website/images/properties-hero.png") }}') center/cover no-repeat;
    }

    .properties-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.5));
    }

    .properties-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        padding: 0 24px;
        margin-bottom: 40px;
    }

    .properties-hero h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }

    .properties-hero p {
        font-size: 1.25rem;
        opacity: 0.9;
        margin-bottom: 0;
    }

    .search-container {
        position: relative;
        z-index: 10;
        margin-top: -80px;
    }

    .search-bar-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }
</style>
@endpush

@section('content')
    <!-- Hero Section -->
    <div class="properties-hero">
        <div class="properties-hero-content">
            <h1>Find Your Dream Space</h1>
            <p>Explore our curated list of premium properties across the most desirable locations.</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="container search-container">
        <div class="search-bar-wrapper">
            <div class="search-bar" style="box-shadow: var(--shadow-lg); background: var(--white); border-radius: var(--radius-lg);">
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
    </div>

    <!-- Properties Grid -->
    <section class="properties-section" style="padding-top: 80px; padding-bottom: 120px;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 60px;">
                <h2 style="font-size: 2.5rem; color: var(--dark); margin-bottom: 16px;">Available Properties</h2>
                <p style="color: var(--text-light); font-size: 1.125rem;">Discover the perfect place to call home from our curated selection.</p>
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
                    <h3>No properties found matching your criteria.</h3>
                </div>
                @endforelse
            </div>

            <div style="margin-top: 40px; display: flex; justify-content: center;">
                {{ $properties->links() }}
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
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
