@extends('admin.layout.structure')

@section('admin_content')
    <div class="page-header">
        <h2>Dashboard Overview</h2>
        <p style="color: var(--admin-text-light);">Welcome back, here's what's happening with your properties today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon primary"><i class="fa-solid fa-house"></i></div>
            </div>
            <div class="stat-value">{{ $totalProperties }}</div>
            <div class="stat-label">Total Properties</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon success"><i class="fa-solid fa-user-tie"></i></div>
            </div>
            <div class="stat-value">{{ $totalAgents }}</div>
            <div class="stat-label">Active Agents</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon warning"><i class="fa-solid fa-envelope"></i></div>
            </div>
            <div class="stat-value">{{ $totalInquiries }}</div>
            <div class="stat-label">Total Inquiries</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon danger"><i class="fa-solid fa-eye"></i></div>
            </div>
            <div class="stat-value">{{ $totalVisits }}</div>
            <div class="stat-label">Total Visits</div>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Property Listings</h3>
            <a href="{{ route('admin.properties') }}" class="btn-admin btn-admin-primary">View All</a>
        </div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Property</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Agent</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProperties as $property)
                    <tr>
                        <td style="display: flex; align-items: center; gap: 12px;">
                            <img src="{{ $property->images->first()->image_path ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=100&h=100&fit=crop' }}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;" alt="Property Image">
                            <div>
                                <div style="font-weight: 600;">{{ $property->title }}</div>
                                <div style="font-size: 0.75rem; color: var(--admin-text-light);">ID: #PT-{{ $property->id }}</div>
                            </div>
                        </td>
                        <td>{{ $property->location ?? $property->city ?? 'Location not available' }}</td>
                        <td>₹{{ number_format($property->price) }}{{ $property->rent_or_sale == 'rent' ? '/mo' : '' }}</td>
                        <td>{{ $property->user->name ?? 'Unknown' }}</td>
                        <td><span class="status-badge status-active">Active</span></td>
                        <td><button class="btn-admin" style="background: none; color: var(--admin-primary);"><i class="fa-solid fa-pen-to-square"></i></button></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">No recent properties found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
