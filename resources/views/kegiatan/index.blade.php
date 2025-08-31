@extends('layouts.app')

@section('page-title', 'Data Kegiatan')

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
        <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Kegiatan
        </a>
    </div>
    
    <!-- Search Form -->
    <div class="search-container" style="margin-bottom: 0; width: 400px;">
        <form action="{{ route('kegiatan.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" 
                   placeholder="Cari kegiatan..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-danger ms-2">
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
        ({{ $kegiatans->count() }} data ditemukan)
    </div>
@endif

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fas fa-calendar-alt me-2"></i>Data Kegiatan</h3>
        <p>Daftar kegiatan yang telah direncanakan</p>
    </div>
    
    @if($kegiatans && $kegiatans->count() > 0)
    <table class="modern-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Tempat</th>
                <th>Penanggung Jawab</th>
                <th>Partisipan</th>
                <th>Keterangan</th>
                <th>Foto</th>  
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($kegiatans as $index => $kegiatan)
            @php
                // Hitung jumlah partisipan dari daftar_partisipan
                $partisipanArray = [];
                $actualCount = 0;
                
                if($kegiatan->daftar_partisipan) {
                    $partisipanArray = array_filter(array_map('trim', explode(',', $kegiatan->daftar_partisipan)));
                    $actualCount = count($partisipanArray);
                }
                
                // Gunakan jumlah dari daftar jika ada, atau dari field manual
                $displayCount = $actualCount > 0 ? $actualCount : ($kegiatan->jumlah_partisipan ?? 0);
            @endphp
            
            <tr>
                <td>
                    <div class="table-number">{{ $kegiatans->firstItem() + $index }}</div>
                </td>
                <td>
                    <div class="kegiatan-info">
                        <div class="kegiatan-name">{{ $kegiatan->nama_kegiatan }}</div>
                    </div>
                </td>
                <td>
                    <div class="date-info">
                        <div class="date-day">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d/m/Y') }}</div>
                        <div class="date-text">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->dayName }}</div>
                    </div>
                </td>
                <td>
                    <div class="time-info">
                        <span class="time-badge">{{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') }}</span>
                        <span class="time-separator">-</span>
                        <span class="time-badge">{{ \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') }}</span>
                    </div>
                </td>
                <td>
                    <div class="tempat-info">
                        <i class="fas fa-map-marker-alt me-1"></i>
                        <span class="tempat-text">{{ $kegiatan->tempat }}</span>
                    </div>
                </td>
                <td>
                    <div class="petugas-info">
                        <div class="petugas-avatar">
                            {{ strtoupper(substr($kegiatan->penanggung_jawab, 0, 1)) }}
                        </div>
                        <span class="petugas-name">{{ $kegiatan->penanggung_jawab }}</span>
                    </div>
                </td>
                <td>
                    @if($kegiatan->daftar_partisipan && $actualCount > 0)
                        <button type="button" class="btn btn-sm btn-outline-primary partisipan-btn" 
                                data-bs-toggle="modal" data-bs-target="#partisipanModal{{ $kegiatan->id }}">
                            <i class="fas fa-users me-1"></i>
                            {{ $displayCount }} orang
                            <i class="fas fa-eye ms-1"></i>
                        </button>
                    @else
                        <span class="partisipan-badge">
                            <i class="fas fa-users me-1"></i>
                            {{ $displayCount }} orang
                        </span>
                    @endif
                </td>
                <td>
                    @if($kegiatan->keterangan)
                        <div class="kegiatan-text" title="{{ $kegiatan->keterangan }}">
                            {{ Str::limit($kegiatan->keterangan, 50) }}
                        </div>
                    @else
                        <span class="text-muted fst-italic">-</span>
                    @endif
                </td>
                <td>
                    @if($kegiatan->foto_kegiatan)
                        <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}" 
                            alt="Foto {{ $kegiatan->nama_kegiatan }}" 
                            class="table-photo"
                            data-bs-toggle="modal" 
                            data-bs-target="#photoModal{{ $kegiatan->id }}"
                            style="cursor: pointer; width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <div class="no-photo">
                            <i class="fas fa-image text-muted"></i>
                            <small class="text-muted d-block">Tidak ada foto</small>
                        </div>
                    @endif
                </td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('kegiatan.edit', $kegiatan->id) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('kegiatan.destroy', $kegiatan->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Hapus" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="table-footer">
        <div class="table-info">
            <i class="fas fa-info-circle"></i>
            <span>Total: {{ $kegiatans->total() }} data kegiatan</span>
        </div>
        <div class="last-update">
            Last updated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @else
    {{-- Empty State --}}
    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <h4>Belum Ada Kegiatan</h4>
        <p>Tidak ada kegiatan yang tersedia untuk ditampilkan</p>
        @if(request('search'))
            <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-primary btn-sm mt-2">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke semua data
            </a>
        @else
            <a href="{{ route('kegiatan.create') }}" class="btn btn-primary btn-sm mt-2">
                <i class="fas fa-plus me-1"></i>Tambah Kegiatan
            </a>
        @endif
    </div>
    @endif
</div>

<!-- Pagination -->
@if($kegiatans->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $kegiatans->appends(request()->query())->links() }}
    </div>
@endif

<!-- Summary Cards -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-2x text-primary mb-3"></i>
                <h5 class="card-title text-muted">Total Kegiatan</h5>
                <h2 class="text-primary fw-bold">{{ $kegiatans->total() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt fa-2x text-success mb-3"></i>
                <h5 class="card-title text-muted">Kegiatan Bulan Ini</h5>
                <h2 class="text-success fw-bold">{{ $kegiatanBulanIni ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Foto -->
@foreach($kegiatans as $kegiatan)
@if($kegiatan->foto_kegiatan)
<div class="modal fade" 
     id="photoModal{{ $kegiatan->id }}" 
     tabindex="-1" 
     aria-labelledby="photoModalLabel{{ $kegiatan->id }}" 
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoModalLabel{{ $kegiatan->id }}">
                    <i class="fas fa-camera me-2"></i>Foto: {{ $kegiatan->nama_kegiatan }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img src="{{ asset('storage/' . $kegiatan->foto_kegiatan) }}" 
                     alt="Foto {{ $kegiatan->nama_kegiatan }}" 
                     class="modal-photo">
            </div>
            <div class="modal-footer">
                <div class="photo-info">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}
                        <i class="fas fa-map-marker-alt ms-3 me-1"></i>{{ $kegiatan->tempat }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

<!-- Modal untuk Daftar Partisipan -->
@foreach($kegiatans as $kegiatan)
@php
    $partisipanArray = [];
    $actualCount = 0;
    
    if($kegiatan->daftar_partisipan) {
        $partisipanArray = array_filter(array_map('trim', explode(',', $kegiatan->daftar_partisipan)));
        $actualCount = count($partisipanArray);
    }
@endphp

@if($kegiatan->daftar_partisipan && $actualCount > 0)
<div class="modal fade" 
     id="partisipanModal{{ $kegiatan->id }}" 
     tabindex="-1" 
     aria-labelledby="partisipanModalLabel{{ $kegiatan->id }}" 
     aria-hidden="true"
     data-bs-backdrop="true" 
     data-bs-keyboard="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <div class="d-flex align-items-center">
                    <div class="modal-icon-wrapper">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-1" id="partisipanModalLabel{{ $kegiatan->id }}">Daftar Partisipan</h5>
                        <small class="modal-subtitle">{{ $kegiatan->nama_kegiatan }}</small>
                    </div>
                </div>
                <button type="button" 
                        class="btn-close btn-close-custom" 
                        data-bs-dismiss="modal" 
                        aria-label="Close"></button>
            </div>
            
            <div class="modal-body modal-body-custom">
                <!-- Info Kegiatan -->
                <div class="row mb-4">
                    <div class="col-md-4 text-center mb-2">
                        <div class="info-card">
                            <i class="fas fa-calendar-alt text-primary mb-2"></i>
                            <div class="info-label">Tanggal</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-2">
                        <div class="info-card">
                            <i class="fas fa-clock text-success mb-2"></i>
                            <div class="info-label">Waktu</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-2">
                        <div class="info-card">
                            <i class="fas fa-map-marker-alt text-warning mb-2"></i>
                            <div class="info-label">Tempat</div>
                            <div class="info-value">{{ $kegiatan->tempat }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Daftar Partisipan -->
                <h6 class="participant-title"><i class="fas fa-users me-2"></i>Daftar Nama</h6>
                <div class="row">
                    @foreach($partisipanArray as $index => $nama)
                        <div class="col-md-6 mb-2">
                            <div class="participant-item">
                                <div class="participant-avatar">
                                    {{ strtoupper(substr(trim($nama), 0, 1)) }}
                                </div>
                                <div class="participant-info">
                                    <div class="participant-name">{{ trim($nama) }}</div>
                                    <small class="participant-number">Partisipan #{{ $index + 1 }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Total -->
                <div class="text-center mt-4">
                    <div class="total-participants">
                        <i class="fas fa-users fa-2x me-3"></i>
                        <div>
                            <h4 class="mb-0">{{ $actualCount }}</h4>
                            <small>Total Partisipan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

{{-- Script untuk perbaikan modal --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk membersihkan modal state
    function cleanupModalState() {
        // Hapus semua backdrop yang tertinggal
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => backdrop.remove());
        
        // Reset body state
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Pastikan semua modal dalam state tersembunyi
        document.querySelectorAll('.modal').forEach(modal => {
            modal.classList.remove('show');
            modal.style.display = 'none';
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('aria-modal');
        });
    }
    
    // Cleanup awal saat halaman dimuat
    cleanupModalState();
    
    // Perbaikan untuk tombol partisipan
    document.querySelectorAll('.partisipan-btn').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Cleanup terlebih dahulu
            cleanupModalState();
            
            const modalId = this.getAttribute('data-bs-target');
            const modalElement = document.querySelector(modalId);
            
            if (modalElement) {
                // Buat instance modal baru
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: true,
                    keyboard: true,
                    focus: true
                });
                
                modal.show();
            }
        });
    });
    
    // Perbaikan untuk foto
    document.querySelectorAll('.table-photo').forEach(function(img) {
        img.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Cleanup terlebih dahulu
            cleanupModalState();
            
            const modalId = this.getAttribute('data-bs-target');
            const modalElement = document.querySelector(modalId);
            
            if (modalElement) {
                // Buat instance modal baru
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: true,
                    keyboard: true,
                    focus: true
                });
                
                modal.show();
            }
        });
    });
    
    // Handle semua modal events untuk cleanup yang lebih baik
    document.querySelectorAll('.modal').forEach(function(modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function() {
            // Cleanup setelah modal ditutup
            setTimeout(() => {
                cleanupModalState();
            }, 100);
        });
        
        modalElement.addEventListener('hide.bs.modal', function() {
            // Cleanup saat modal akan ditutup
            const instance = bootstrap.Modal.getInstance(modalElement);
            if (instance) {
                instance.dispose();
            }
        });
    });
    
    // Handle tombol close secara manual
    document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const modal = this.closest('.modal');
            if (modal) {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                } else {
                    // Fallback manual close
                    modal.classList.remove('show');
                    modal.style.display = 'none';
                    cleanupModalState();
                }
            }
        });
    });
    
    // Handle backdrop click
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            const modalInstance = bootstrap.Modal.getInstance(e.target);
            if (modalInstance) {
                modalInstance.hide();
            } else {
                cleanupModalState();
            }
        }
    });
    
    // Handle ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal.show');
            openModals.forEach(modal => {
                const modalInstance = bootstrap.Modal.getInstance(modal);
                if (modalInstance) {
                    modalInstance.hide();
                } else {
                    cleanupModalState();
                }
            });
        }
    });
    
    // Cleanup saat halaman akan di-unload
    window.addEventListener('beforeunload', function() {
        cleanupModalState();
    });
});

// Script asli untuk konfirmasi delete
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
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
            if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')) {
                this.closest('form').submit();
            }
        }
    });
});

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});
</script>

{{-- CSS minimal - hanya perbaikan yang diperlukan --}}
<style>
/* Perbaikan minimal untuk modal */
.modal {
    z-index: 1055 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}

/* Pastikan tidak ada backdrop yang tertinggal */
body.modal-open {
    padding-right: 0 !important;
}

/* Force cleanup untuk modal yang bermasalah */
.modal.fade:not(.show) {
    display: none !important;
}

/* Pastikan gambar dan tombol bisa diklik */
.table-photo,
.partisipan-btn {
    cursor: pointer;
    pointer-events: auto;
    position: relative;
    z-index: 1;
}

/* CSS asli dari design Anda tetap dipertahankan */
.photo-preview-container {
    position: relative;
    width: 60px;
    height: 60px;
    border-radius: 8px;
    overflow: hidden;
    margin: 0 auto;
}

.table-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.photo-preview-container:hover .table-photo {
    transform: scale(1.1);
}

.photo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
}

.photo-preview-container:hover .photo-overlay {
    opacity: 1;
}

.no-photo {
    text-align: center;
    padding: 1rem;
    color: #6c757d;
}

.no-photo i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.modal-photo {
    width: 100%;
    height: auto;
    max-height: 70vh;
    object-fit: contain;
}

.photo-info {
    flex-grow: 1;
    text-align: left;
}

.kegiatan-info {
    display: flex;
    flex-direction: column;
}

.kegiatan-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 2px;
}

.time-info {
    display: flex;
    align-items: center;
    gap: 5px;
}

.time-separator {
    color: #6c757d;
    font-weight: 500;
}

.tempat-info {
    display: flex;
    align-items: center;
    color: #495057;
}

.tempat-text {
    font-weight: 500;
}

.partisipan-badge {
    background: #e9ecef;
    color: #495057;
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 0.85rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
}

.partisipan-btn {
    transition: all 0.3s ease;
    border-radius: 15px !important;
    font-weight: 500;
}

.partisipan-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.modal-content-custom {
    border-radius: 15px;
    border: none;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.modal-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 1.5rem;
}

.modal-icon-wrapper {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
}

.modal-subtitle {
    opacity: 0.9;
}

.btn-close-custom {
    filter: invert(1);
    opacity: 0.8;
}

.btn-close-custom:hover {
    opacity: 1;
}

.modal-body-custom {
    background: #f8f9fa;
    padding: 1.5rem;
}

.info-card {
    padding: 1rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}

.info-card:hover {
    transform: translateY(-2px);
}

.info-label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.info-value {
    font-weight: bold;
    color: #333;
}

.participant-title {
    color: #333;
    font-weight: 600;
    margin-bottom: 1rem;
    border-bottom: 2px solid #dee2e6;
    padding-bottom: 0.5rem;
}

.participant-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

.participant-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.participant-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    margin-right: 1rem;
    font-size: 1.1rem;
}

.participant-info {
    flex-grow: 1;
}

.participant-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.2rem;
}

.participant-number {
    color: #6c757d;
}

.total-participants {
    display: inline-flex;
    align-items: center;
    padding: 1.5rem;
    border-radius: 15px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}
</style>
@endsection