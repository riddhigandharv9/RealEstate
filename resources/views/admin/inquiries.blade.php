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
            max-width: 600px;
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

        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--admin-border);
            border-radius: var(--radius);
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            resize: vertical;
            min-height: 120px;
        }

        .form-group textarea:focus {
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
        
        .message-box {
            background: #F8FAFC;
            padding: 16px;
            border-radius: var(--radius);
            border: 1px solid var(--admin-border);
            margin-bottom: 24px;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .reply-box {
            background: rgba(16, 185, 129, 0.05);
            padding: 16px;
            border-radius: var(--radius);
            border: 1px solid rgba(16, 185, 129, 0.2);
            margin-bottom: 24px;
            font-size: 0.95rem;
            line-height: 1.6;
        }
    </style>

    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Manage Inquiries</h2>
            <p style="color: var(--admin-text-light);">View and reply to customer inquiries.</p>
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

    <div class="card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Property</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $inquiry)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $inquiry->name }}</div>
                            <div style="font-size: 0.75rem; color: var(--admin-text-light);">{{ $inquiry->email }}</div>
                        </td>
                        <td>
                            @if($inquiry->property)
                                <a href="{{ route('property-details', $inquiry->property->id) }}" target="_blank" style="color: var(--admin-primary); font-weight: 500;">{{ Str::limit($inquiry->property->title, 20) }}</a>
                            @else
                                <span style="color: var(--admin-text-light);">General Inquiry</span>
                            @endif
                        </td>
                        <td style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--admin-text-light);">
                            {{ $inquiry->message }}
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'unread' => ['bg' => 'rgba(239, 68, 68, 0.1)', 'color' => 'var(--danger)'],
                                    'read' => ['bg' => 'rgba(245, 158, 11, 0.1)', 'color' => 'var(--warning)'],
                                    'replied' => ['bg' => 'rgba(16, 185, 129, 0.1)', 'color' => 'var(--success)']
                                ];
                                $colors = $statusColors[$inquiry->status] ?? $statusColors['unread'];
                            @endphp
                            <span class="status-badge" style="background: {{ $colors['bg'] }}; color: {{ $colors['color'] }}; text-transform: capitalize;">
                                {{ $inquiry->status }}
                            </span>
                        </td>
                        <td style="color: var(--admin-text-light);">{{ $inquiry->created_at->format('M d, Y') }}</td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                @if($inquiry->status === 'unread')
                                    <form action="{{ route('admin.inquiries.read', $inquiry->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-admin" style="background: rgba(245, 158, 11, 0.1); color: var(--warning); padding: 8px 12px; font-size: 0.8rem;" title="Mark as Read">
                                            <i class="fa-solid fa-envelope-open"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <button type="button" class="btn-admin btn-admin-primary" style="padding: 8px 12px; font-size: 0.8rem;" onclick="openReplyModal({{ json_encode(['id' => $inquiry->id, 'name' => $inquiry->name, 'message' => $inquiry->message, 'status' => $inquiry->status, 'reply' => $inquiry->reply]) }})">
                                    <i class="fa-solid fa-reply"></i> {{ $inquiry->status === 'replied' ? 'View Reply' : 'Reply' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if($inquiries->isEmpty())
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--admin-text-light);">
                            <i class="fa-solid fa-envelope-open-text" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.5;"></i>
                            <p>No inquiries found.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        @if($inquiries->hasPages())
            <div class="card-footer" style="padding: 20px 24px; border-top: 1px solid var(--admin-border);">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>

    <!-- Reply Modal -->
    <div id="replyModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Inquiry Details</h3>
                <button class="modal-close" onclick="closeModal('replyModal')"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <div style="margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--admin-text-light);">Message from <span id="modal_name"></span>:</div>
            <div id="modal_message" class="message-box"></div>
            
            <div id="reply_section" style="display: none;">
                <div style="margin-bottom: 8px; font-weight: 600; font-size: 0.9rem; color: var(--success);">Your Reply:</div>
                <div id="modal_reply_text" class="reply-box"></div>
                <div class="btn-group">
                    <button type="button" class="btn-cancel" onclick="closeModal('replyModal')">Close</button>
                </div>
            </div>
            
            <form id="replyForm" method="POST" style="display: none;">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label>Write your reply</label>
                    <textarea name="reply" required placeholder="Type your response here..."></textarea>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn-cancel" onclick="closeModal('replyModal')">Cancel</button>
                    <button type="submit" class="btn-admin btn-admin-primary"><i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i> Send Reply</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function openModal(id) {
                document.getElementById(id).classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeModal(id) {
                document.getElementById(id).classList.remove('active');
                document.body.style.overflow = '';
            }

            function openReplyModal(inquiry) {
                document.getElementById('modal_name').textContent = inquiry.name;
                document.getElementById('modal_message').textContent = inquiry.message;
                
                if (inquiry.status === 'replied') {
                    document.getElementById('reply_section').style.display = 'block';
                    document.getElementById('modal_reply_text').textContent = inquiry.reply;
                    document.getElementById('replyForm').style.display = 'none';
                } else {
                    document.getElementById('reply_section').style.display = 'none';
                    document.getElementById('replyForm').style.display = 'block';
                    document.getElementById('replyForm').action = `/admin/inquiries/${inquiry.id}/reply`;
                }
                
                openModal('replyModal');
            }

            // Close modal when clicking outside
            document.querySelectorAll('.modal').forEach(modal => {
                modal.addEventListener('click', function (e) {
                    if (e.target === this) {
                        closeModal(this.id);
                    }
                });
            });
        </script>
    @endpush
@endsection
