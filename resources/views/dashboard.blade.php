{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Card -->
<div class="info-card">
    <h2>Selamat Datang di SiJAGA</h2>
    <p>Sistem Informasi Jadwal & Kegiatan - Kelola jadwal dan kegiatan dengan mudah</p>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px;">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt fa-2x mb-3"></i>
                <h4>{{ $totalJadwal ?? 0 }}</h4>
                <p class="mb-0">Total Jadwal</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); border-radius: 15px;">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-3"></i>
                <h4>{{ $jadwalHariIni ?? 0 }}</h4>
                <p class="mb-0">Jadwal Hari Ini</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px;">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-3"></i>
                <h4>{{ $totalPetugas ?? 0 }}</h4>
                <p class="mb-0">Total Petugas</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 15px; color: #333 !important;">
            <div class="card-body text-center">
                <i class="fas fa-building fa-2x mb-3" style="color: #333;"></i>
                <h4 style="color: #333;">{{ $totalDivisi ?? 0 }}</h4>
                <p class="mb-0" style="color: #333;">Total Divisi</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="table-container">
            <h5 class="mb-3"><i class="fas fa-tachometer-alt me-2"></i>Quick Actions</h5>
            <div class="d-grid gap-2">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Tambah Jadwal Baru
                    </a>
                @endif
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-list me-2"></i>Lihat Semua Jadwal
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="table-container">
            <h5 class="mb-3"><i class="fas fa-calendar-day me-2"></i>Jadwal Hari Ini</h5>
            @if(isset($jadwalHariIniList) && $jadwalHariIniList->count() > 0)
                @foreach($jadwalHariIniList as $jadwal)
                    <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                        <div>
                            <strong>{{ $jadwal->waktu }}</strong> - {{ $jadwal->nama_petugas }}
                            <br><small class="text-muted">{{ $jadwal->divisi }}</small>
                        </div>
                        <span class="badge bg-primary">{{ $jadwal->shift }}</span>
                    </div>
                @endforeach
            @else
                <div class="text-center text-muted py-3">
                    <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
                    Tidak ada jadwal hari ini
                </div>
            @endif
        </div>
    </div>
</div>
@endsection