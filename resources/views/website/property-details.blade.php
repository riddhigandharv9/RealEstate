
@extends('website.layout.structure')

@section('title', 'Property Details - RentNest')
@section('description', 'View detailed information about this property including features, price, and contact information')

@section('content')
    <!-- Property Details -->
    <section class="property-details-section">
        <div class="container">
            <div class="property-details-container">
                <div class="property-gallery">
                    <img src="{{ $property->image }}" alt="{{ $property->title }}" class="property-main-image">
                </div>
                <div class="property-info">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h2>{{ $property->title }}</h2>
                        <button class="like-btn {{ $isLiked ? 'liked' : '' }}" id="detailLikeBtn" data-id="{{ $property->id }}">
                            <i class="fa-{{ $isLiked ? 'solid' : 'regular' }} fa-heart"></i>
                        </button>
                    </div>
                    <div class="property-price-detail">₹{{ number_format($property->price) }}{{ $property->rent_or_sale == 'rent' ? '/month' : '' }}</div>
                    <div class="property-meta">
                        <div class="meta-item">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $property->location ?? $property->city ?? 'Location not available' }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fa-solid fa-building"></i>
                            <span style="text-transform: capitalize;">{{ $property->type }}</span>
                        </div>
                        <div class="meta-item">
                            <i class="fa-solid fa-tag"></i>
                            <span style="text-transform: capitalize;">For {{ $property->rent_or_sale }}</span>
                        </div>
                    </div>
                    <div class="property-description">
                        <p>{{ $property->description ?? 'This beautiful property offers modern amenities and comfortable living spaces. Perfect for families or professionals looking for a convenient location with easy access to transportation, shopping, and entertainment.' }}</p>
                    </div>
                    <div class="property-features-grid">
                        @if($property->beds > 0)
                        <div class="feature-card"><i class="fa-solid fa-bed"></i><div>{{ $property->beds }} Bedrooms</div></div>
                        @endif
                        @if($property->baths > 0)
                        <div class="feature-card"><i class="fa-solid fa-bath"></i><div>{{ $property->baths }} Bathrooms</div></div>
                        @endif
                        <div class="feature-card"><i class="fa-solid fa-vector-square"></i><div>{{ $property->sqft }} sqft</div></div>
                    </div>
                    <div class="owner-card">
                        <img src="{{ $property->agent['avatar'] ?? '/website/images/default-avatar.png' }}" alt="{{ $property->agent['name'] ?? 'Owner' }}" class="owner-avatar">
                        <div class="owner-details">
                            <h4>{{ $property->agent['name'] ?? 'Owner' }}</h4>
                            <p>{{ $property->agent['role'] ?? 'Agent' }}</p>
                        </div>
                        <div class="contact-actions">
                            <button class="btn btn-primary">
                                <i class="fa-solid fa-phone"></i> Contact
                            </button>
                            <button class="btn btn-outline">
                                <i class="fa-solid fa-envelope"></i> Message
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        .property-details-section {
            padding: 140px 0 100px;
            background: #F9FAFB;
        }

        .property-details-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 50px;
            background: white;
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.05);
        }

        .property-gallery {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            height: 500px;
        }

        .property-main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .property-gallery:hover .property-main-image {
            transform: scale(1.05);
        }

        .property-info {
            display: flex;
            flex-direction: column;
        }

        .property-info h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
            margin: 0;
            letter-spacing: -1px;
        }

        .property-price-detail {
            font-size: 2rem;
            font-weight: 800;
            color: #4F46E5;
            margin-bottom: 24px;
        }

        .property-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #F3F4F6;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            background: #F3F4F6;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #4B5563;
        }

        .meta-item i {
            color: #4F46E5;
        }

        .property-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #6B7280;
            margin-bottom: 40px;
        }

        .property-features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .feature-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid #F3F4F6;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: #4F46E5;
            background: #F5F3FF;
        }

        .feature-card i {
            font-size: 1.25rem;
            color: #4F46E5;
        }

        .owner-card {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background: #F9FAFB;
            border-radius: 24px;
            margin-top: auto;
        }

        .owner-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
        }

        .owner-details h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0;
            color: #111827;
        }

        .owner-details p {
            font-size: 0.875rem;
            color: #6B7280;
            margin: 0;
        }

        .contact-actions {
            margin-left: auto;
            display: flex;
            gap: 12px;
        }

        .like-btn {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            border: 1px solid #F3F4F6;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .like-btn:hover {
            background: #FEE2E2;
            color: #EF4444;
            border-color: #FEE2E2;
        }

        .like-btn.liked {
            background: #FEE2E2;
            color: #EF4444;
            border-color: #FEE2E2;
        }

        @media (max-width: 1024px) {
            .property-details-container {
                grid-template-columns: 1fr;
            }
            .contact-actions {
                margin-left: 0;
                margin-top: 20px;
                width: 100%;
            }
            .owner-card {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const detailLikeBtn = document.getElementById('detailLikeBtn');
            if(detailLikeBtn) {
                detailLikeBtn.addEventListener('click', () => {
                    const propertyId = detailLikeBtn.getAttribute('data-id');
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
                                detailLikeBtn.classList.add('liked');
                                detailLikeBtn.innerHTML = '<i class="fa-solid fa-heart"></i>';
                            } else if (data.status === 'removed') {
                                detailLikeBtn.classList.remove('liked');
                                detailLikeBtn.innerHTML = '<i class="fa-regular fa-heart"></i>';
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                });
            }
        });
    </script>
@endpush