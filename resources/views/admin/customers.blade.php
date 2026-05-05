@extends('admin.layout.structure')

@section('admin_content')
    <style>
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
            backdrop-filter: blur(4px);
        }

        .modal.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: var(--white);
            padding: 32px;
            border-radius: var(--radius);
            width: 100%;
            max-width: 500px;
            box-shadow: var(--shadow-md);
            transform: translateY(20px);
            transition: transform 0.2s ease;
        }

        .modal.active .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--admin-text);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--admin-text-light);
            cursor: pointer;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: var(--admin-text);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--admin-text);
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--admin-border);
            border-radius: var(--radius);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 32px;
        }

        .btn-cancel {
            padding: 10px 20px;
            background: #F1F5F9;
            color: var(--admin-text);
            border: none;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-cancel:hover {
            background: #E2E8F0;
        }

        .alert {
            padding: 16px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
    </style>

    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Manage Customers</h2>
            <p style="color: var(--admin-text-light);">View, edit, and moderate all customer accounts.</p>
        </div>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Customers Table -->
    <div class="card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Details</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td style="color: var(--admin-text-light);">#{{ $customer->id }}</td>
                        <td style="display: flex; align-items: center; gap: 12px;">
                            <img src="{{ $customer->profile_image ?? 'https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '&background=random' }}"
                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            <div>
                                <div style="font-weight: 600;">{{ $customer->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--admin-text-light);">{{ $customer->email }}</div>
                            </div>
                        </td>
                        <td>
                            @if($customer->phone)
                                <i class="fa-solid fa-phone"
                                    style="font-size: 0.8rem; color: var(--admin-text-light); margin-right: 6px;"></i>
                                {{ $customer->phone }}
                            @else
                                <span style="color: var(--admin-text-light); font-style: italic;">Not provided</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge" style="background: {{ $customer->status == 'active' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' }}; color: {{ $customer->status == 'active' ? 'var(--success)' : 'var(--danger)' }}; text-transform: capitalize;">
                                {{ $customer->status }}
                            </span>
                        </td>
                        <td style="color: var(--admin-text-light);">{{ $customer->created_at->format('M d, Y') }}</td>
                        <td>
                            <form action="{{ route('admin.customers.toggle-status', $customer->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                @if($customer->status === 'active')
                                    <button type="submit" class="btn-admin" style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 8px 12px; font-size: 0.8rem;">
                                        <i class="fa-solid fa-ban" style="margin-right: 4px;"></i> Block
                                    </button>
                                @else
                                    <button type="submit" class="btn-admin" style="background: rgba(16, 185, 129, 0.1); color: var(--success); padding: 8px 12px; font-size: 0.8rem;">
                                        <i class="fa-solid fa-check" style="margin-right: 4px;"></i> Unblock
                                    </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach

                @if($customers->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--admin-text-light);">
                            <i class="fa-solid fa-users-slash" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.5;"></i>
                            <p>No customers found.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($customers->hasPages())
            <div class="card-footer" style="padding: 20px 24px; border-top: 1px solid var(--admin-border);">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection