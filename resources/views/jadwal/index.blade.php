@extends('layouts.app')

@section('page-title', 'Data Jadwal')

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
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Jadwal
            </a>
        @endif
    </div>
    
    <!-- Search Form -->
    <div class="search-container" style="margin-bottom: 0; width: 400px;">
        <form action="{{ route('jadwal.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" 
                   placeholder="Cari berdasarkan tanggal, waktu, divisi, petugas..." 
                   value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-secondary">
                <i class="fas fa-search"></i>
            </button>
            @if(request('search'))
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-danger ms-2">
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
        ({{ $jadwals->count() }} data ditemukan)
    </div>
@endif

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fas fa-calendar-alt me-2"></i>Jadwal Pegawai</h3>
        <p>Daftar jadwal pegawai</p>
    </div>
    
    @if($jadwals && $jadwals->count() > 0)
    <table class="modern-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
                <th>Divisi</th>
                <th>Petugas</th>
                <th>Kegiatan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $index => $jadwal)
            @php
            try {
                $tanggalJadwal = \Carbon\Carbon::parse($jadwal->hari_tanggal);
                $sekarang = \Carbon\Carbon::now();
                
                // Parsing waktu yang lebih toleran
                $waktuString = $jadwal->waktu ?? '';
                
                // Hapus detik jika ada (13:33:00 -> 13:33)
                $waktuString = preg_replace('/:[0-9]{2}$/', '', $waktuString);
                
                if (strpos($waktuString, '-') !== false) {
                    $waktuArray = explode('-', $waktuString);
                    $jamMulai = trim($waktuArray[0]);
                    $jamSelesai = trim($waktuArray[1]);
                } else {
                    $jamMulai = $jamSelesai = trim($waktuString);
                }
                
                // Buat datetime sederhana
                $jamMulaiArray = explode(':', $jamMulai);
                $jamSelesaiArray = explode(':', $jamSelesai);
                
                $datetimeMulai = $tanggalJadwal->copy()->setTime(
                    (int)($jamMulaiArray[0] ?? 0), 
                    (int)($jamMulaiArray[1] ?? 0), 
                    0
                );
                
                $datetimeSelesai = $tanggalJadwal->copy()->setTime(
                    (int)($jamSelesaiArray[0] ?? 0), 
                    (int)($jamSelesaiArray[1] ?? 0), 
                    0
                );
                
                // Logika status sama seperti sebelumnya...
                if ($datetimeSelesai->lt($sekarang)) {
                    $status = 'Selesai';
                    $statusClass = 'status-selesai';
                    $statusIcon = 'fas fa-check-circle';
                } elseif ($tanggalJadwal->isSameDay($sekarang) && $sekarang->between($datetimeMulai, $datetimeSelesai)) {
                    $status = 'Sedang Berlangsung';
                    $statusClass = 'status-berlangsung';
                    $statusIcon = 'fas fa-clock';
                } else {
                    $status = 'Upcoming';
                    $statusClass = 'status-upcoming';
                    $statusIcon = 'fas fa-calendar-plus';
                }
                
            } catch (Exception $e) {
                $status = 'Error';
                $statusClass = 'status-error';
                $statusIcon = 'fas fa-exclamation-triangle';
            }
            @endphp
            <tr>
                <td>
                    <div class="table-number">{{ $index + 1 }}</div>
                </td>
                <td>
                    <div class="date-info">
                        <div class="date-day">{{ \Carbon\Carbon::parse($jadwal->hari_tanggal)->format('d/m/Y') }}</div>
                        <div class="date-text">{{ \Carbon\Carbon::parse($jadwal->hari_tanggal)->locale('id')->dayName }}</div>
                    </div>
                </td>
                <td>
                    <span class="time-badge">
                        {{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}
                    </span>
                </td>
                <td>
                    <span class="status-badge {{ $statusClass }}">
                        <i class="{{ $statusIcon }} me-1"></i>{{ $status }}
                    </span>
                </td>
                <td>
                    <span class="divisi-badge">{{ $jadwal->divisi }}</span>
                </td>
                <td>
                    <div class="petugas-info">
                        <div class="petugas-avatar">
                            {{ strtoupper(substr($jadwal->nama_petugas, 0, 1)) }}
                        </div>
                        <span class="petugas-name">{{ $jadwal->nama_petugas }}</span>
                    </div>
                </td>
                <td>
                    <div class="kegiatan-text">{{ $jadwal->kegiatan_harian }}</div>
                </td>
                <td>
                    @if(auth()->user()->role === 'admin')
                    <div class="action-buttons">
                        <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Hapus" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="table-footer">
        <div class="table-info">
            <i class="fas fa-info-circle"></i>
            <span>Total: {{ $jadwals->count() }} data jadwal</span>
        </div>
        <div class="last-update">
            Last updated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @else
    {{-- Empty State --}}
    <div class="empty-state">
        <i class="fas fa-calendar-times"></i>
        <h4>Belum Ada Jadwal</h4>
        <p>Tidak ada jadwal yang tersedia untuk ditampilkan</p>
    </div>
    @endif
</div>

{{-- Script untuk konfirmasi delete (opsional) --}}
<script>
    // Konfirmasi hapus dengan SweetAlert (jika menggunakan SweetAlert)
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Jika menggunakan SweetAlert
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
                // Fallback ke confirm biasa
                if (confirm('Apakah Anda yakin ingin menghapus jadwal ini?')) {
                    this.closest('form').submit();
                }
            }
        });
    });
</script>

<style>
/* CSS untuk styling status badge */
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

.status-selesai {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-berlangsung {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
    animation: pulse 2s infinite;
}

.status-upcoming {
    background-color: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

/* PERBAIKAN: Tambahkan style untuk status error */
.status-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(255, 193, 7, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
    }
}

/* Responsive untuk status badge */
@media (max-width: 768px) {
    .status-badge {
        font-size: 10px;
        padding: 3px 8px;
    }
}
</style>

@endsection