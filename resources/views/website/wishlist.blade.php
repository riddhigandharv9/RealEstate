
@extends('website.layout.structure')

@section('title', 'My Wishlist - RentNest')
@section('description', 'View and manage your favorite properties on RentNest')

@section('content')
    <!-- Wishlist Section -->
    <section class="wishlist-section" style="padding: 80px 0; min-height: 60vh;">
        <div class="container">
            <div class="section-header" style="margin-bottom: 40px;">
                <h2 style="font-size: 2.5rem; color: var(--dark); font-weight: 800;">My Wishlist</h2>
                <p style="color: var(--text-light); margin-top: 8px;">You have {{ $wishlistItems->count() }} properties in your wishlist.</p>
            </div>

            @if($wishlistItems->isEmpty())
                <div style="text-align: center; padding: 60px 0; background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border);">
                    <div style="font-size: 4rem; color: var(--primary-light); margin-bottom: 24px;">
                        <i class="fa-regular fa-heart"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; color: var(--dark); margin-bottom: 16px;">Your wishlist is empty</h3>
                    <p style="color: var(--text-light); margin-bottom: 32px;">Looks like you haven't added any properties to your wishlist yet.</p>
                    <a href="{{ route('properties') }}" class="btn btn-primary">Browse Properties</a>
                </div>
            @else
                <div class="property-grid">
                    @foreach($wishlistItems as $item)
                        @php $property = $item->property; @endphp
                        <div class="property-card" id="property-{{ $property->id }}">
                            <div class="property-img">
                                <span class="property-tag {{ $property->rent_or_sale ?? 'rent' }}">For {{ ucfirst($property->rent_or_sale ?? 'rent') }}</span>
                                <button class="like-btn liked" onclick="toggleWishlist({{ $property->id }})">
                                    <i class="fa-solid fa-heart"></i>
                                </button>
                                <img src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $property->title }}">
                            </div>
                            <div class="property-content">
                                <div class="property-price">₹{{ number_format($property->price) }}<span>/{{ $property->rent_or_sale == 'rent' ? 'month' : '' }}</span></div>
                                <h3 class="property-title">
                                    <a href="{{ route('property-details', $property->id) }}">{{ $property->title }}</a>
                                </h3>
                                <div class="property-location"><i class="fa-solid fa-location-dot"></i> {{ $property->location }}</div>
                                <div class="property-features">
                                    <div class="feature"><i class="fa-solid fa-bed"></i> {{ $property->beds }} Bed</div>
                                    <div class="feature"><i class="fa-solid fa-bath"></i> {{ $property->baths }} Bath</div>
                                    <div class="feature"><i class="fa-solid fa-vector-square"></i> {{ $property->sqft }} sqft</div>
                                </div>
                                <div class="property-footer">
                                    <div class="owner">
                                        <img src="{{ $property->user->profile_image ?? 'https://randomuser.me/api/portraits/men/32.jpg' }}" alt="{{ $property->user->name }}">
                                        <div class="owner-info">
                                            <h4>{{ $property->user->name }}</h4>
                                            <p>{{ ucfirst($property->user->role) }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('property-details', $property->id) }}" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.875rem;">View</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <form id="toggle-wishlist-form" action="" method="POST" style="display: none;">
        @csrf
    </form>
@endsection

@push('scripts')
<script>
    function toggleWishlist(propertyId) {
        const form = document.getElementById('toggle-wishlist-form');
        const url = "{{ route('toggle-wishlist', ':id') }}".replace(':id', propertyId);
        
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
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
            if (data && data.status === 'removed') {
                const card = document.getElementById('property-' + propertyId);
                if (card) {
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.remove();
                        // Refresh page if no more items
                        if (document.querySelectorAll('.property-card').length === 0) {
                            location.reload();
                        }
                    }, 300);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>
@endpush