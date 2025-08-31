@extends('layouts.app')

@section('page-title', 'Laporan Sistem')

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

<!-- Action Section -->
<div class="action-section">
    <div class="controls-row">
        <!-- Left Section: Filter Cards -->
        <div class="controls-left">
            <div class="summary-cards">
                <a href="{{ route('laporan.index', ['report_type' => 'jadwal']) }}" 
                   class="summary-card {{ $reportType === 'jadwal' ? 'active' : '' }}">
                    <div class="card-glow"></div>
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-label">Jadwal</div>
                        <div class="card-count">{{ $statistik['jadwal'] ?? 0 }}</div>
                    </div>
                    <div class="card-particles">
                        <div class="particle"></div>
                        <div class="particle"></div>
                        <div class="particle"></div>
                    </div>
                </a>

                <a href="{{ route('laporan.index', ['report_type' => 'kegiatan']) }}" 
                   class="summary-card {{ $reportType === 'kegiatan' ? 'active' : '' }}">
                    <div class="card-glow"></div>
                    <div class="card-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-label">Kegiatan</div>
                        <div class="card-count">{{ $statistik['kegiatan'] ?? 0 }}</div>
                    </div>
                    <div class="card-particles">
                        <div class="particle"></div>
                        <div class="particle"></div>
                        <div class="particle"></div>
                    </div>
                </a>

                <a href="{{ route('laporan.index', ['report_type' => 'menu_harian']) }}" 
                   class="summary-card {{ $reportType === 'menu_harian' ? 'active' : '' }}">
                    <div class="card-glow"></div>
                    <div class="card-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-label">Menu Harian</div>
                        <div class="card-count">{{ $statistik['menu_harian'] ?? 0 }}</div>
                    </div>
                    <div class="card-particles">
                        <div class="particle"></div>
                        <div class="particle"></div>
                        <div class="particle"></div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Right Section: Export & Filter -->
        <div class="controls-right">
            <div class="filter-export-group">
                <!-- Quick Filter Buttons -->
                <div class="quick-filters">
                    <button type="button" class="filter-btn {{ $filter === 'all' ? 'active' : '' }}" 
                            onclick="applyFilter('all')">
                        <div class="btn-shine"></div>
                        <i class="fas fa-list me-1"></i>Semua Data
                    </button>
                    <button type="button" class="filter-btn {{ $filter === 'today' ? 'active' : '' }}" 
                            onclick="applyFilter('today')">
                        <div class="btn-shine"></div>
                        <i class="fas fa-calendar-day me-1"></i>Hari Ini
                    </button>
                    <button type="button" class="filter-btn {{ $filter === 'month' ? 'active' : '' }}" 
                            onclick="applyFilter('month')">
                        <div class="btn-shine"></div>
                        <i class="fas fa-calendar-alt me-1"></i>Bulan Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Date Range (Hidden by default) -->
    <div class="custom-date-section" id="customDateSection" style="display: none;">
        <form method="GET" action="{{ route('laporan.index') }}" class="custom-date-form">
            <input type="hidden" name="report_type" value="{{ $reportType }}">
            <input type="hidden" name="filter" value="custom">
            
            <div class="date-inputs-row">
                <div class="date-input-group">
                    <label class="date-label">Tanggal Mulai</label>
                    <input type="date" name="custom_start_date" class="date-input" 
                           value="{{ $customStartDate ?? '' }}">
                </div>
                <div class="date-input-group">
                    <label class="date-label">Tanggal Selesai</label>
                    <input type="date" name="custom_end_date" class="date-input" 
                           value="{{ $customEndDate ?? '' }}">
                </div>
                <div class="date-input-group">
                    <button type="submit" class="btn-apply-filter">
                        <div class="btn-shine"></div>
                        <i class="fas fa-search me-1"></i>Terapkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Filter Info -->
@if($filter !== 'all')
    <div class="alert alert-info">
        <div class="alert-glow"></div>
        <i class="fas fa-info-circle me-2"></i>
        Menampilkan laporan {{ ucfirst(str_replace('_', ' ', $reportType)) }} dengan filter: 
        <strong>{{ $filterLabel ?? ucfirst($filter) }}</strong>
        ({{ $data->total() }} data ditemukan)
    </div>
@else
    <div class="alert alert-success">
        <div class="alert-glow"></div>
        <i class="fas fa-check-circle me-2"></i>
        Menampilkan <strong>semua data</strong> laporan {{ ucfirst(str_replace('_', ' ', $reportType)) }}
        ({{ $data->total() }} total data)
    </div>
@endif

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <div class="header-content">
            <h3><i class="fas fa-chart-bar me-2"></i>Laporan {{ ucfirst(str_replace('_', ' ', $reportType)) }}</h3>
            <p>Data laporan sistem SIMJK SPPG 
                @if($filter === 'all')
                    - <strong>Semua Data</strong>
                @else
                    - Filter: {{ $filterLabel ?? ucfirst($filter) }}
                @endif
            </p>
        </div>
        <div class="header-actions">
            <span class="total-badge">Total: {{ $data->total() }} records</span>
            <button type="button" class="btn-filter-toggle" onclick="toggleCustomDate()">
                <i class="fas fa-calendar-plus me-1"></i>Custom Filter
            </button>
            <!-- Pindahkan Export PDF ke sini -->
            <a href="{{ route('laporan.export.pdf', request()->query()) }}" class="btn-export">
                <div class="btn-shine"></div>
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </a>
        </div>
    </div>
    
    <!-- Include appropriate table partial based on report type -->
    @if($reportType === 'jadwal')
        @include('laporan.partials.jadwal-table')
    @elseif($reportType === 'kegiatan')
        @include('laporan.partials.kegiatan-table')
    @else
        @include('laporan.partials.menu-table')
    @endif
    
    <!-- Table Footer & Pagination (only show if there's data) -->
    @if($data && $data->count() > 0)
    <div class="table-footer">
        <div class="table-info">
            <i class="fas fa-info-circle"></i>
            <span>Menampilkan {{ $data->firstItem() }}-{{ $data->lastItem() }} dari {{ $data->total() }} data
                @if($filter === 'all')
                    (Semua Data)
                @else
                    (Filter: {{ ucfirst($filter) }})
                @endif
            </span>
        </div>
        <div class="last-update">
            Last updated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $data->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* Action Section - Ultra Modern with Visual Effects */
.action-section {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(25px);
    border-radius: 24px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 
        0 20px 40px rgba(0,0,0,0.15),
        0 8px 32px rgba(255,255,255,0.05) inset,
        0 1px 0 rgba(255,255,255,0.2) inset;
    position: relative;
    overflow: hidden;
}

.action-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, 
        transparent 0%, 
        #00d4ff 25%, 
        #4285f4 50%, 
        #7c3aed 75%, 
        transparent 100%);
    animation: borderGlow 3s ease-in-out infinite;
}

@keyframes borderGlow {
    0%, 100% { opacity: 0.5; transform: translateX(-100%); }
    50% { opacity: 1; transform: translateX(100%); }
}

.controls-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
    position: relative;
    z-index: 2;
}

.controls-left {
    display: flex;
    align-items: center;
    gap: 1.8rem;
    flex: 1;
}

/* Stunning Summary Cards */
.summary-cards {
    display: flex;
    gap: 1.5rem;
    align-items: center;
}

.summary-card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(20px);
    border-radius: 18px;
    padding: 1.3rem 1.5rem;
    text-decoration: none;
    color: white;
    min-width: 130px;
    text-align: center;
    box-shadow: 
        0 12px 28px rgba(0,0,0,0.18),
        0 6px 24px rgba(255,255,255,0.08) inset,
        0 1px 0 rgba(255,255,255,0.15) inset;
    transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    border: 1px solid rgba(255,255,255,0.15);
    position: relative;
    overflow: hidden;
}

.card-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 150%;
    height: 150%;
    background: radial-gradient(circle, rgba(66, 133, 244, 0.3) 0%, transparent 70%);
    transform: translate(-50%, -50%) scale(0);
    transition: transform 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    z-index: 0;
}

.card-icon {
    font-size: 1.4rem;
    margin-bottom: 0.8rem;
    opacity: 0.9;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.card-content {
    position: relative;
    z-index: 2;
}

.card-particles {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(255,255,255,0.6);
    border-radius: 50%;
    opacity: 0;
    animation: float 4s infinite ease-in-out;
}

.particle:nth-child(1) { top: 20%; left: 20%; animation-delay: 0s; }
.particle:nth-child(2) { top: 60%; left: 80%; animation-delay: 1.3s; }
.particle:nth-child(3) { top: 80%; left: 30%; animation-delay: 2.6s; }

@keyframes float {
    0%, 100% { transform: translateY(0px) scale(0); opacity: 0; }
    50% { transform: translateY(-20px) scale(1); opacity: 1; }
}

.summary-card:hover {
    transform: translateY(-8px) rotateX(5deg) rotateY(5deg);
    box-shadow: 
        0 30px 60px rgba(0,0,0,0.25),
        0 15px 45px rgba(66, 133, 244, 0.3),
        0 8px 32px rgba(255,255,255,0.12) inset;
    text-decoration: none;
    color: white;
}

.summary-card:hover .card-glow {
    transform: translate(-50%, -50%) scale(1);
}

.summary-card:hover .card-icon {
    transform: scale(1.2) rotate(10deg);
    color: #00d4ff;
}

.summary-card.active {
    background: linear-gradient(135deg, rgba(66, 133, 244, 0.3), rgba(124, 58, 237, 0.3));
    border: 2px solid rgba(66, 133, 244, 0.5);
    transform: translateY(-4px);
    box-shadow: 
        0 20px 40px rgba(66, 133, 244, 0.4),
        0 10px 30px rgba(124, 58, 237, 0.3),
        0 0 0 1px rgba(255,255,255,0.2) inset;
}

.summary-card.active::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4285f4, #7c3aed, #00d4ff);
    border-radius: 20px 20px 0 0;
    animation: activeGlow 2s ease-in-out infinite;
}

@keyframes activeGlow {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 1; }
}

.card-label {
    font-size: 0.8rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.8rem;
    opacity: 0.9;
    color: #e2e8f0;
}

.summary-card.active .card-label {
    color: #00d4ff;
    text-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
}

.card-count {
    font-size: 2.2rem;
    font-weight: 900;
    line-height: 1;
    color: white;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

/* Filter & Export Section */
.controls-right {
    flex-shrink: 0;
    min-width: 200px; /* Pastikan ada space minimum */
}

.filter-export-group {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap; /* Allow wrapping jika perlu */
}

.quick-filters {
    display: flex;
    gap: 0.8rem;
    align-items: center;
    flex-wrap: wrap; /* Allow wrapping */
}

.filter-btn {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 14px;
    padding: 12px 18px;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    backdrop-filter: blur(15px);
    position: relative;
    overflow: hidden;
    cursor: pointer;
    white-space: nowrap; /* Prevent text wrapping */
}

.filter-btn .btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.filter-btn:hover .btn-shine {
    left: 100%;
}

.filter-btn:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(66, 133, 244, 0.5);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.2);
}

.filter-btn.active {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    border-color: #4285f4;
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.4);
}

.btn-export {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border: none;
    border-radius: 14px;
    padding: 12px 24px;
    color: white;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
    position: relative;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    z-index: 10; /* Pastikan di atas elemen lain */
    white-space: nowrap; /* Prevent text wrapping */
    min-width: 120px; /* Minimum width */
}

.btn-export .btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.btn-export:hover .btn-shine {
    left: 100%;
}

.btn-export:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 12px 35px rgba(239, 68, 68, 0.4);
    text-decoration: none;
    color: white;
}

/* Custom Date Section */
.custom-date-section {
    margin-top: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
}

.date-inputs-row {
    display: flex;
    gap: 1.5rem;
    align-items: end;
}

.date-input-group {
    flex: 1;
}

.date-label {
    display: block;
    color: white;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.date-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    color: white;
    font-weight: 500;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.date-input:focus {
    outline: none;
    border-color: #4285f4;
    box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.2);
    background: rgba(255,255,255,0.15);
}

.btn-apply-filter {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    border: none;
    border-radius: 12px;
    padding: 12px 24px;
    color: white;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-apply-filter .btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.btn-apply-filter:hover .btn-shine {
    left: 100%;
}

.btn-apply-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.4);
}

/* Enhanced Alert Info */
.alert-info, .alert-success {
    color: white;
    border: none;
    border-radius: 18px;
    margin-bottom: 1.5rem;
    padding: 1.2rem 1.8rem;
    backdrop-filter: blur(15px);
    position: relative;
    overflow: hidden;
}

.alert-info {
    background: linear-gradient(135deg, rgba(66, 133, 244, 0.9), rgba(124, 58, 237, 0.9));
    box-shadow: 
        0 10px 30px rgba(66, 133, 244, 0.3),
        0 4px 15px rgba(255,255,255,0.1) inset;
}

.alert-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.9), rgba(5, 150, 105, 0.9));
    box-shadow: 
        0 10px 30px rgba(16, 185, 129, 0.3),
        0 4px 15px rgba(255,255,255,0.1) inset;
}

.alert-glow {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: alertGlow 3s infinite;
}

@keyframes alertGlow {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Table Container - Ultra Modern Design */
.table-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    box-shadow: 
        0 20px 40px rgba(0,0,0,0.15),
        0 8px 32px rgba(255,255,255,0.05) inset;
    border: 1px solid rgba(255,255,255,0.2);
    overflow: hidden;
    position: relative;
}

.table-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 2rem;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.table-header::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #4285f4, #7c3aed, #00d4ff);
}

.header-content h3 {
    color: #1e293b;
    font-weight: 800;
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.header-content p {
    color: #64748b;
    margin: 0;
    font-weight: 500;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.total-badge {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.9rem;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
}

.btn-filter-toggle {
    background: rgba(66, 133, 244, 0.1);
    border: 1px solid rgba(66, 133, 244, 0.3);
    border-radius: 12px;
    padding: 8px 16px;
    color: #4285f4;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-filter-toggle:hover {
    background: rgba(66, 133, 244, 0.2);
    transform: translateY(-1px);
}

/* Modern Table */
.modern-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.modern-table th {
    background: white !important; 
    color: #294168ff !important; /* Teks gelap pada background terang */
    font-weight: 800;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 1.2rem;
    border-bottom: 2px solid #4285f4;
    text-align: left;
    position: relative;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
}

.modern-table th::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #4285f4, #7c3aed, #00d4ff);
    opacity: 1;
}

.modern-table td {
    padding: 1.2rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
}

.modern-table tbody tr:hover td {
    background: linear-gradient(135deg, #f8fafc 0%, #f0f9ff 100%);
    transform: translateX(8px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Table Elements */
.table-number {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
}

.date-info {
    text-align: center;
}

.date-day {
    font-weight: 700;
    font-size: 1rem;
    color: #1e293b;
    line-height: 1;
}

.date-text {
    font-size: 0.8rem;
    color: #64748b;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-top: 0.3rem;
}

.time-info {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    justify-content: center;
}

.time-start, .time-end {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.9rem;
}

.time-separator {
    color: #64748b;
    font-weight: 700;
}

.time-badge {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
    text-align: center;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.activity-badge, .menu-badge {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
    min-width: 120px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.division-badge {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
}

.target-badge {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.partisipan-badge {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: white;
    padding: 8px 16px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
}

.tempat-info {
    display: flex;
    align-items: center;
    color: #495057;
}

.tempat-text {
    font-weight: 500;
}

.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-selesai {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.status-berlangsung {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    animation: pulse-status 2s infinite;
}

.status-upcoming {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
}

@keyframes pulse-status {
    0% {
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }
    50% {
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.6);
    }
    100% {
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }
}

.description-text {
    color: #64748b;
    line-height: 1.5;
    max-width: 250px;
}

/* Table Footer */
.table-footer {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 1.5rem 2rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-info {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
    font-weight: 600;
    font-size: 0.9rem;
}

.last-update {
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #64748b;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1.5rem;
    opacity: 0.5;
    color: #cbd5e1;
}

.empty-state h4 {
    color: #475569;
    margin-bottom: 1rem;
    font-weight: 700;
}

.empty-state p {
    margin-bottom: 2rem;
    color: #64748b;
    font-size: 1.1rem;
}

.empty-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-empty-action {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-empty-action .btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.btn-empty-action:hover .btn-shine {
    left: 100%;
}

.btn-empty-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.4);
    text-decoration: none;
    color: white;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .controls-row {
        flex-direction: column;
        gap: 2rem;
        align-items: stretch;
    }
    
    .filter-export-group {
        justify-content: center;
    }
    
    .quick-filters {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .header-actions {
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.8rem;
    }
}

@media (max-width: 768px) {
    .action-section {
        padding: 2rem;
    }
    
    .controls-left {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .summary-cards {
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .summary-card {
        min-width: 110px;
        padding: 1.2rem 1.3rem;
    }
    
    .filter-export-group {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .quick-filters {
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .filter-btn {
        font-size: 0.8rem;
        padding: 10px 14px;
    }
    
    .date-inputs-row {
        flex-direction: column;
        gap: 1rem;
    }
    
    .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .header-actions {
        align-self: stretch;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.8rem;
    }
    
    .modern-table {
        font-size: 0.9rem;
    }
    
    .modern-table th,
    .modern-table td {
        padding: 0.8rem;
    }
    
    .table-footer {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
}

@media (max-width: 576px) {
    .action-section {
        padding: 1.5rem;
        border-radius: 20px;
    }
    
    .summary-card {
        min-width: 100px;
        padding: 1rem 1.2rem;
    }
    
    .card-count {
        font-size: 1.8rem;
    }
    
    .modern-table {
        font-size: 0.8rem;
    }
    
    .modern-table,
    .modern-table thead,
    .modern-table tbody,
    .modern-table th,
    .modern-table td,
    .modern-table tr {
        display: block;
    }
    
    .modern-table thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }
    
    .modern-table tr {
        background: white;
        border-radius: 12px;
        margin-bottom: 1rem;
        padding: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .modern-table td {
        border: none;
        position: relative;
        padding: 0.8rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .modern-table td:before {
        content: attr(data-label) ": ";
        font-weight: 700;
        color: #1e293b;
        display: inline-block;
        min-width: 100px;
    }
}
</style>

<script>
function applyFilter(filterType) {
    const url = new URL(window.location);
    
    url.searchParams.set('filter', filterType);
    
    if (filterType !== 'custom') {
        url.searchParams.delete('custom_start_date');
        url.searchParams.delete('custom_end_date');
    }
    
    const customSection = document.getElementById('customDateSection');
    if (customSection) {
        customSection.style.display = 'none';
    }
    
    window.location.href = url.toString();
}

function toggleCustomDate() {
    const customSection = document.getElementById('customDateSection');
    const isVisible = customSection.style.display !== 'none';
    
    if (isVisible) {
        customSection.style.display = 'none';
    } else {
        customSection.style.display = 'block';
        customSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

// Global function for nutrition toggle (used by menu-table partial)
function toggleNutrition(itemId) {
    const details = document.getElementById('nutrition-' + itemId);
    const nutritionInfo = details.parentElement;
    const isVisible = details.style.display !== 'none';
    
    // Hide all other nutrition details
    document.querySelectorAll('.nutrition-details').forEach(el => {
        if (el.id !== 'nutrition-' + itemId) {
            el.style.display = 'none';
            el.parentElement.removeAttribute('data-expanded');
        }
    });
    
    if (isVisible) {
        details.style.display = 'none';
        nutritionInfo.removeAttribute('data-expanded');
    } else {
        details.style.display = 'block';
        nutritionInfo.setAttribute('data-expanded', 'true');
    }
}

// Global functions for participants toggle (used by kegiatan-table partial)
function toggleParticipants(itemId) {
    const participantsList = document.getElementById('participants-' + itemId);
    const isVisible = participantsList.style.display !== 'none';
    
    // Hide all other participant lists
    document.querySelectorAll('.participants-list').forEach(el => {
        if (el.id !== 'participants-' + itemId) {
            el.style.display = 'none';
        }
    });
    
    participantsList.style.display = isVisible ? 'none' : 'block';
}

function expandDescription(itemId) {
    const shortDesc = document.getElementById('desc-short-' + itemId);
    const fullDesc = document.getElementById('desc-full-' + itemId);
    
    shortDesc.style.display = 'none';
    fullDesc.style.display = 'block';
}

function collapseDescription(itemId) {
    const shortDesc = document.getElementById('desc-short-' + itemId);
    const fullDesc = document.getElementById('desc-full-' + itemId);
    
    fullDesc.style.display = 'none';
    shortDesc.style.display = 'block';
}

document.addEventListener('DOMContentLoaded', function() {
    // Set data-label attributes for mobile responsiveness
    const tables = document.querySelectorAll('.modern-table');
    tables.forEach(table => {
        const headers = table.querySelectorAll('th');
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (headers[index]) {
                    cell.setAttribute('data-label', headers[index].textContent);
                }
            });
        });
    });
    
    // Smooth scrolling
    document.documentElement.style.scrollBehavior = 'smooth';
    
    // Filter button animations
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
    
    // Action button loading states
    const actionButtons = document.querySelectorAll('.btn-export, .btn-apply-filter, .btn-empty-action');
    actionButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!this.classList.contains('loading')) {
                this.classList.add('loading');
                const originalText = this.innerHTML;
                
                if (this.classList.contains('btn-export')) {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating PDF...';
                } else if (this.classList.contains('btn-apply-filter')) {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Applying Filter...';
                } else {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
                }
                
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.innerHTML = originalText;
                }, 3000);
            }
        });
    });
    
    // Enhanced hover effects for summary cards
    const summaryCards = document.querySelectorAll('.summary-card');
    summaryCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const particles = this.querySelectorAll('.particle');
            particles.forEach((particle, index) => {
                particle.style.animationDelay = (index * 0.3) + 's';
                particle.style.opacity = '1';
            });
        });
        
        card.addEventListener('mouseleave', function() {
            const particles = this.querySelectorAll('.particle');
            particles.forEach(particle => {
                particle.style.opacity = '0';
            });
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert && alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    if (alert && alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
    
    // Intersection Observer for table animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe table rows for staggered animation
    const tableRows = document.querySelectorAll('.modern-table tbody tr');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        row.style.transition = `all 0.5s ease ${index * 0.1}s`;
        observer.observe(row);
    });
    
    // Add loading state to page navigation
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const loader = document.createElement('div');
            loader.className = 'page-loader';
            loader.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat data...';
            document.body.appendChild(loader);
        });
    });
});

// Performance optimization: Debounce resize events
let resizeTimeout;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
        // Recalculate any dynamic layouts if needed
        const tables = document.querySelectorAll('.modern-table');
        tables.forEach(table => {
            // Trigger reflow for responsive adjustments
            table.style.display = 'none';
            table.offsetHeight; // Trigger reflow
            table.style.display = '';
        });
    }, 250);
});
</script>

<!-- Additional Styles for Enhanced User Experience -->
<style>
/* Page loader for navigation */
.page-loader {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 1.5rem 2rem;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    z-index: 9999;
    font-weight: 600;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Enhanced pagination styles */
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 0;
    padding: 0;
}

.pagination .page-item .page-link {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(66, 133, 244, 0.2);
    color: #4285f4;
    padding: 0.75rem 1rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.pagination .page-item .page-link:hover {
    background: #4285f4;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.3);
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    border-color: #4285f4;
    color: white;
    box-shadow: 0 4px 15px rgba(66, 133, 244, 0.4);
}

.pagination .page-item.disabled .page-link {
    background: rgba(255, 255, 255, 0.5);
    border-color: rgba(226, 232, 240, 0.5);
    color: #94a3b8;
    cursor: not-allowed;
}

/* Alert enhancements */
.alert-dismissible {
    position: relative;
    overflow: hidden;
    animation: slideInFromTop 0.5s ease;
}

@keyframes slideInFromTop {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-dismissible .btn-close {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    padding: 0.5rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.alert-dismissible .btn-close:hover {
    background: rgba(255, 255, 255, 0.3);
    opacity: 1;
    transform: scale(1.1);
}

/* Loading states */
.loading {
    pointer-events: none;
    opacity: 0.8;
    position: relative;
}

.loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.1);
    border-radius: inherit;
}

/* Accessibility improvements */
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* Focus styles for better accessibility */
.filter-btn:focus,
.btn-export:focus,
.btn-apply-filter:focus,
.btn-filter-toggle:focus {
    outline: 2px solid #4285f4;
    outline-offset: 2px;
}

/* Print styles */
@media print {
    .action-section,
    .alert,
    .table-footer,
    .pagination {
        display: none !important;
    }
    
    .table-container {
        box-shadow: none;
        border: 1px solid #ddd;
    }
    
    .modern-table {
        font-size: 12px;
    }
    
    .modern-table th,
    .modern-table td {
        padding: 8px;
        border: 1px solid #ddd;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .summary-card {
        border: 2px solid white;
    }
    
    .filter-btn,
    .btn-export {
        border: 2px solid currentColor;
    }
    
    .modern-table th,
    .modern-table td {
        border: 1px solid #000;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
</style>

@endsection