
@extends('website.layout.structure')

@section('title', 'Agents & Brokers - RentNest')
@section('description', 'Meet our professional real estate agents and brokers ready to help you find your perfect property.')

@section('content')
    <!-- Header -->
    <header class="page-header">
        <div class="container">
            <h1>Our Agents & Brokers</h1>
            <p>Meet our professional team ready to help you find your perfect property.</p>
        </div>
    </header>

    <!-- Agents Section -->
    <section class="agents-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Professional Real Estate Experts</h2>
                <p class="section-subtitle">Browse through our experienced team members ready to assist you</p>
            </div>

            <div class="agents-grid">
                @forelse($agents as $agent)
                <div class="agent-card">
                    <div class="agent-card-header">
                        <img src="{{ $agent->avatar ?? '/website/images/default-avatar.png' }}" alt="{{ $agent->name }}" class="agent-avatar">
                    </div>
                    <div class="agent-card-body">
                        <h3 class="agent-name">{{ $agent->name }}</h3>
                        <span class="agent-role">{{ $agent->role ?? 'Agent' }}</span>

                        <div class="agent-info">
                            <div class="agent-info-item">
                                <div class="agent-info-value">{{ rand(10, 45) }}</div>
                                <div class="agent-info-label">Properties</div>
                            </div>
                            <div class="agent-info-item">
                                @php $rating = number_format(rand(45, 50)/10, 1); @endphp
                                <div class="agent-info-value">{{ $rating }}</div>
                                <div class="agent-info-label">Rating</div>
                            </div>
                        </div>

                        <div class="agent-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-stroke"></i>
                            <span class="rating-value">{{ $rating }}</span>
                        </div>

                        <div class="agent-actions">
                            <a href="{{ route('agent-profile', ['id' => $agent->id]) }}" class="btn btn-view-profile">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                            <button class="btn btn-contact">
                                <i class="fas fa-phone"></i> Contact
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                    <h3>No agents found.</h3>
                </div>
                @endforelse
            </div>

            <div style="margin-top: 40px; display: flex; justify-content: center;">
                {{ $agents->links() }}
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        :root {
            --primary-dark: #4338CA;
            --primary-light: #E0E7FF;
            --secondary: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --bg-light: #F9FAFB;
            --bg-lighter: #F3F4F6;
            --border-color: #E5E7EB;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            padding: 80px 0;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%),
                        url('https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?w=1600&h=800&fit=crop') center/cover;
            background-attachment: fixed;
            color: var(--white);
            text-align: center;
            position: relative;
        }

        .page-header h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .page-header p {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* ===== AGENTS SECTION ===== */
        .agents-section {
            padding: 100px 0;
            background-color: var(--bg-light);
            position: relative;
            z-index: 10;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 50px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== AGENTS GRID ===== */
        .agents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        /* ===== AGENT CARD IMPROVED ===== */
        .agent-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            border: 1px solid rgba(0, 0, 0, 0.03);
            animation: fadeInUp 0.6s ease-out backwards;
        }

        .agent-card:hover {
            box-shadow: 0 20px 40px -15px rgba(79, 70, 229, 0.2);
            transform: translateY(-10px);
            border-color: rgba(79, 70, 229, 0.1);
        }

        .agent-card-header {
            padding: 40px 20px 20px;
            background: linear-gradient(180deg, var(--primary-light) 0%, rgba(255, 255, 255, 0) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .agent-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.4s ease;
        }

        .agent-card:hover .agent-avatar {
            transform: scale(1.05);
            box-shadow: 0 15px 30px rgba(79, 70, 229, 0.2);
        }

        .agent-card-body {
            padding: 0 30px 30px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .agent-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .agent-role {
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .agent-info {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 20px 0;
            border-top: 1px dashed var(--border-color);
            border-bottom: 1px dashed var(--border-color);
            margin-bottom: 25px;
            gap: 30px;
        }

        .agent-info-item {
            text-align: center;
        }

        .agent-info-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1;
        }

        .agent-info-label {
            font-size: 0.75rem;
            color: var(--text-light);
            text-transform: uppercase;
            margin-top: 5px;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .agent-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
        }

        .agent-rating i {
            color: #FBBF24;
            font-size: 0.9rem;
        }

        .rating-value {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 1rem;
        }

        .agent-actions {
            display: flex;
            gap: 12px;
            width: 100%;
            margin-top: auto;
        }

        .agent-actions .btn {
            flex: 1;
            padding: 12px;
            font-size: 0.9rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-view-profile {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .btn-view-profile:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.3);
        }

        .btn-contact {
            background-color: var(--bg-light);
            color: var(--text-dark);
            border: 1px solid var(--border-color);
        }

        .btn-contact:hover {
            background-color: #eee;
            color: var(--primary);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .page-header {
                padding: 120px 0 60px;
                clip-path: none;
            }
            .page-header h1 {
                font-size: 2.5rem;
            }
            .agents-section {
                padding: 60px 0;
                margin-top: 0;
            }
            .agents-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush