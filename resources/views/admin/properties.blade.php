@extends('admin.layout.structure')

@section('admin_content')
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Manage Properties</h2>
            <p style="color: var(--admin-text-light);">View, edit, and moderate all property listings on the platform.</p>
        </div>
        <button class="btn-admin btn-admin-primary"><i class="fa-solid fa-plus"></i> Add New Property</button>
    </div>

    <!-- Filters -->
    <div class="card" style="margin-bottom: 32px; padding: 20px;">
        <div style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label style="display: block; font-size: 0.8rem; margin-bottom: 8px; font-weight: 600;">Status</label>
                <select style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: var(--radius);">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Pending</option>
                    <option>Expired</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display: block; font-size: 0.8rem; margin-bottom: 8px; font-weight: 600;">Category</label>
                <select style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: var(--radius);">
                    <option>All Categories</option>
                    <option>Apartment</option>
                    <option>House</option>
                    <option>Commercial</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label style="display: block; font-size: 0.8rem; margin-bottom: 8px; font-weight: 600;">Sort By</label>
                <select style="width: 100%; padding: 10px; border: 1px solid var(--admin-border); border-radius: var(--radius);">
                    <option>Newest First</option>
                    <option>Oldest First</option>
                    <option>Price: High to Low</option>
                    <option>Price: Low to High</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Properties Table -->
    <div class="card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th><input type="checkbox"></th>
                    <th>Property Details</th>
                    <th>Type</th>
                    <th>Added By</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($properties as $property)
                <tr>
                    <td><input type="checkbox"></td>
                    <td style="display: flex; align-items: center; gap: 12px;">
                        <img src="{{ $property->image }}" style="width: 50px; height: 50px; border-radius: 4px; object-fit: cover;">
                        <div>
                            <div style="font-weight: 600;">{{ $property->title }}</div>
                            <div style="font-size: 0.75rem; color: var(--admin-text-light);"><i class="fa-solid fa-location-dot"></i> {{ $property->location }}</div>
                        </div>
                    </td>
                    <td><span style="font-size: 0.85rem; background: #eee; padding: 4px 8px; border-radius: 4px; text-transform: capitalize;">{{ $property->type }}</span></td>
                    <td>Agent: {{ explode(' ', $property->agent['name'])[1] ?? $property->agent['name'] }}</td>
                    <td style="font-weight: 600;">₹{{ number_format($property->price) }}</td>
                    <td><span class="status-badge status-active">Active</span></td>
                    <td>
                        <div style="display: flex; gap: 10px;">
                            <button class="btn-admin" style="background: rgba(79, 70, 229, 0.1); color: var(--admin-primary); padding: 8px;"><i class="fa-solid fa-eye"></i></button>
                            <button class="btn-admin" style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 8px;"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn-admin" style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 8px;"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="card-footer" style="padding: 20px 24px; border-top: 1px solid var(--admin-border);">
            {{ $properties->links() }}
        </div>
    </div>
@endsection
