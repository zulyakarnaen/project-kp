@extends('layouts.app')

@section('title', 'Dashboard Pegawi')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    /* Reset semua underline pada link dashboard */
    a.dashboard-card,
    a.dashboard-card:hover,
    a.dashboard-card:focus,
    a.dashboard-card:active,
    a.dashboard-card:visited {
        text-decoration: none !important;
        color: inherit !important;
    }
    
    a.dashboard-card h4,
    a.dashboard-card p,
    a.dashboard-card * {
        text-decoration: none !important;
        color: inherit !important;
    }
    
    body {
        background: linear-gradient(#d9decb, #003399, #021859);
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .main-content {
        padding: 20px;
    }
    
    .welcome-section {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px 30px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .welcome-text {
        flex: 1;
    }
    
    .search-section {
        flex-shrink: 0;
        margin-left: 20px;
    }
    
    .search-bar {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        border-radius: 25px;
        padding: 10px 20px;
        color: white;
        width: 300px;
    }
    
    .search-bar::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
    
    .search-bar:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.3);
    }
    
    .profile-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }
    
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }
    
    .dashboard-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 25px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none !important;
        color: inherit;
        height: 200px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
        text-decoration: none !important;
        color: inherit;
    }
    
    .dashboard-card:focus {
        text-decoration: none !important;
        color: inherit;
        outline: none;
    }
    
    .dashboard-card:visited {
        text-decoration: none !important;
        color: inherit;
    }
    
    .dashboard-card * {
        text-decoration: none !important;
    }
    
    .dashboard-card h4 {
        color: white;
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 18px;
    }
    
    .dashboard-card p {
        color: rgba(255, 255, 255, 0.8);
        margin: 0;
        font-size: 14px;
    }
    
    .card-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 20px;
        color: white;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .welcome-section {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .search-section {
            margin-left: 0;
        }
        
        .dashboard-cards {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .dashboard-card {
            height: auto;
            padding: 20px;
        }
        
        .search-bar {
            width: 250px;
        }
    }
    
    @media (max-width: 1200px) {
        .dashboard-cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (min-width: 1400px) {
        .dashboard-cards {
            grid-template-columns: repeat(3, 1fr);
        }
    }
</style>
@endpush

@section('content')

<!-- Main Content -->
<div class="main-content">
    <!-- Welcome Message -->
    <div class="mb-4">
        <h3 style="color: white; margin-bottom: 5px;">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}!</h3>
        <p style="color: rgba(255, 255, 255, 0.8);">Dashboard Pegawai - {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</p>
    </div>
    
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <a href="{{ route('jadwal.index') }}" class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <h4>Jadwal Hari Ini ({{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }})</h4>
            @if($jadwal->isEmpty())
                <p>Tidak ada jadwal untuk hari ini.</p>
            @else
                <ul>
                    @foreach($jadwal as $item)
                        <li>{{ $item->waktu }} - {{ $item->divisi_petugas }} ({{ $item->kegiatan }})</li>
                    @endforeach
                </ul>
            @endif
        </a>
        
        <a href="{{ route('kegiatan.index') }}" class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <h4>Kegiatan Hari Ini</h4>
            <p>Monitor dan kelola kegiatan yang sedang berlangsung</p>
        </a>
        
        <a href="{{ route('menu-harian.index') }}" class="dashboard-card">
            <div class="card-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <h4>Menu Hari Ini</h4>
            <p>Lihat menu makanan dan minuman hari ini</p>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush