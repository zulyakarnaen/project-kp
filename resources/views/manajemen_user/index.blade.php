@extends('layouts.app')

@section('page-title', 'Manajemen User')

@section('content')
<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Action Bar -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('manajemen_user.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah User
            </a>
        @endif
    </div>
    
    <!-- Search Form -->
    <div class="search-container" style="margin-bottom: 0; width: 400px;">
        <form action="{{ route('manajemen_user.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" 
                   placeholder="Cari berdasarkan nama, email, role..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('manajemen_user.index') }}" class="btn btn-outline-danger ms-2">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Search Results Info -->
@if(request('search'))
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Menampilkan hasil pencarian untuk: "<strong>{{ request('search') }}</strong>" 
        ({{ $users->count() }} data ditemukan)
    </div>
@endif

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fas fa-users me-2"></i>Data Pengguna</h3>
        <p>Daftar pengguna sistem SIJAGA</p>
    </div>
    
    @if($users && $users->count() > 0)
    <table class="modern-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Terdaftar</th>
                <th>Last Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            @php
                // Tentukan status badge
                $statusClass = $user->is_active ? 'status-active' : 'status-inactive';
                $statusText = $user->is_active ? 'Aktif' : 'Nonaktif';
                $statusIcon = $user->is_active ? 'fas fa-check-circle' : 'fas fa-times-circle';
                
                // Role badge class
                $roleClass = 'role-' . strtolower(str_replace(' ', '', $user->role));
            @endphp
            <tr>
                <td>
                    <div class="table-number">{{ $index + 1 }}</div>
                </td>
                <td>
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="user-details">
                            <div class="user-name">{{ $user->name }}</div>
                            <div class="user-username">{{ $user->username ?? '@' . strtolower(str_replace(' ', '', $user->name)) }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="email-info">
                        <i class="fas fa-envelope me-2 text-muted"></i>
                        <span>{{ $user->email }}</span>
                    </div>
                </td>
                <td>
                    <span class="role-badge {{ $roleClass }}">
                        <i class="fas fa-user-tag me-1"></i>{{ $user->role }}
                    </span>
                </td>
                <td>
                    <span class="status-badge {{ $statusClass }}">
                        <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
                    </span>
                </td>
                <td>
                    <div class="date-info">
                        <div class="date-day">{{ $user->created_at->format('d/m/Y') }}</div>
                        <div class="date-text">{{ $user->created_at->diffForHumans() }}</div>
                    </div>
                </td>
                <td>
                    <div class="last-login-info">
                        @if($user->last_login_at && $user->last_login_at->year > 1970)
                            <div class="login-date">{{ $user->last_login_at->format('d/m/Y') }}</div>
                            <div class="login-time">{{ $user->last_login_at->format('H:i') }} WIB</div>
                            <div class="login-relative">{{ $user->last_login_at->diffForHumans() }}</div>
                        @else
                            <div class="no-login">
                                <i class="fas fa-clock text-muted me-1"></i>
                                <span class="text-muted">Belum Login</span>
                            </div>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('manajemen_user.edit', $user->id) }}" class="btn-action btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id !== Auth::user()->id)
                                <form action="{{ route('manajemen_user.destroy', $user->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Hapus" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="text-muted">Tidak ada aksi</span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="table-footer">
        <div class="table-info">
            <i class="fas fa-info-circle"></i>
            <span>Total: {{ $users->count() }} pengguna</span>
        </div>
        <div class="last-update">
            Last updated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @else
    {{-- Empty State --}}
    <div class="empty-state">
        <i class="fas fa-users-slash"></i>
        <h4>Belum Ada Pengguna</h4>
        <p>Tidak ada pengguna yang tersedia untuk ditampilkan</p>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('manajemen_user.create') }}" class="btn btn-primary mt-3">
                <i class="fas fa-plus me-2"></i>Tambah User Pertama
            </a>
        @endif
    </div>
    @endif
</div>

{{-- Script untuk konfirmasi delete --}}
<script>
    // Konfirmasi hapus dengan SweetAlert (jika menggunakan SweetAlert)
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Jika menggunakan SweetAlert
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data pengguna yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.closest('form').submit();
                    }
                });
            } else {
                // Fallback ke confirm biasa
                if (confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) {
                    this.closest('form').submit();
                }
            }
        });
    });
</script>

<style>
.login-relative {
    font-size: 11px;
    color: #95a5a6;
    font-style: italic;
}

.no-login {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
}

.no-login i {
    font-size: 10px;
}

/* Update yang sudah ada */
.login-date {
    font-weight: 500;
    color: #2c3e50;
    font-size: 13px; /* Tambahkan ini */
}
/* User-specific styling */
.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 16px;
}

.user-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.user-name {
    font-weight: 600;
    color: #2c3e50;
}

.user-username {
    font-size: 12px;
    color: #7f8c8d;
}

.email-info {
    display: flex;
    align-items: center;
    color: #555;
}

/* Role badges */
.role-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.role-admin {
    background-color: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.role-staff {
    background-color: #dbeafe;
    color: #2563eb;
    border: 1px solid #bfdbfe;
}

.role-operator {
    background-color: #d1fae5;
    color: #059669;
    border: 1px solid #a7f3d0;
}

.role-user {
    background-color: #f3e8ff;
    color: #7c3aed;
    border: 1px solid #e9d5ff;
}

/* Status badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-active {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-inactive {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.last-login-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.login-date {
    font-weight: 500;
    color: #2c3e50;
}

.login-time {
    font-size: 12px;
    color: #7f8c8d;
}

/* Date info styling (reuse from jadwal) */
.date-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.date-day {
    font-weight: 500;
    color: #2c3e50;
}

.date-text {
    font-size: 12px;
    color: #7f8c8d;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .user-info {
        flex-direction: column;
        gap: 8px;
        text-align: center;
    }
    
    .user-avatar {
        align-self: center;
    }
    
    .role-badge,
    .status-badge {
        font-size: 10px;
        padding: 3px 8px;
    }
    
    .email-info {
        font-size: 12px;
    }
}

/* Action buttons hover effects */
.action-buttons .btn-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.btn-edit:hover {
    background-color: #3498db;
}

.btn-delete:hover {
    background-color: #e74c3c;
}
</style>

@endsection