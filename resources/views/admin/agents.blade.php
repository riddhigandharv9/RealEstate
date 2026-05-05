@extends('admin.layout.structure')

@section('admin_content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Manage Agents</h2>
            <p style="color: var(--admin-text-light);">Monitor performance and manage your team of professional real estate agents.</p>
        </div>
        <button class="btn-admin btn-admin-primary"><i class="fa-solid fa-user-plus"></i> Invite New Agent</button>
    </div>

    <!-- Agent Stats -->
    <div class="stats-grid">
        <div class="stat-card" style="border-left: 4px solid var(--admin-primary);">
            <div class="stat-value">42</div>
            <div class="stat-label">Total Agents</div>
        </div>
        <div class="stat-card" style="border-left: 4px solid var(--success);">
            <div class="stat-value">38</div>
            <div class="stat-label">Online Now</div>
        </div>
        <div class="stat-card" style="border-left: 4px solid var(--warning);">
            <div class="stat-value">₹1.2M</div>
            <div class="stat-label">Top Agent Rev</div>
        </div>
    </div>

    <!-- Agents List -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Agents</h3>
            <div class="search-bar" style="width: 250px;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Search agents..." style="padding-top: 8px; padding-bottom: 8px;">
            </div>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Email</th>
                    <th>Properties</th>
                    <th>Total Sales</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agents as $agent)
                <tr>
                    <td style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ $agent->avatar }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        <div>
                            <div style="font-weight: 600;">{{ $agent->name }}</div>
                            <div style="font-size: 0.75rem; color: var(--admin-text-light);">{{ $agent->role }}</div>
                        </div>
                    </td>
                    <td>{{ $agent->email }}</td>
                    <td>{{ rand(10, 50) }}</td>
                    <td>₹{{ number_format(rand(500, 2000)) }}K</td>
                    <td><i class="fa-solid fa-star" style="color: #FBBF24;"></i> {{ number_format(rand(40, 50)/10, 1) }}</td>
                    <td><span class="status-badge status-active">Active</span></td>
                    <td><button class="btn-admin" style="background: none; color: var(--admin-primary);"><i class="fa-solid fa-ellipsis-vertical"></i></button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="card-footer" style="padding: 20px 24px; border-top: 1px solid var(--admin-border);">
            {{ $agents->links() }}
        </div>
    </div>
@endsection
