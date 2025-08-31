@extends('layouts.app')

@section('page-title', 'Data Menu Harian')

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
        <!-- Left Section: Button + Cards + Reset -->
        <div class="controls-left">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('menu-harian.create') }}" class="btn-add-menu">
                    <div class="btn-shine"></div>
                    <i class="fas fa-plus me-2"></i>Tambah Menu
                </a>
            @endif

            <div class="summary-cards">
                <a href="{{ route('menu-harian.index', ['sasaran' => '3B']) }}" 
                   class="summary-card {{ request('sasaran') === '3B' ? 'active' : '' }}">
                    <div class="card-glow"></div>
                    <div class="card-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-label">3B</div>
                        <div class="card-count">{{ $count3B ?? 0 }}</div>
                    </div>
                    <div class="card-particles">
                        <div class="particle"></div>
                        <div class="particle"></div>
                        <div class="particle"></div>
                    </div>
                </a>

                <a href="{{ route('menu-harian.index', ['sasaran' => 'Anak Sekolah']) }}" 
                   class="summary-card {{ request('sasaran') === 'Anak Sekolah' ? 'active' : '' }}">
                    <div class="card-glow"></div>
                    <div class="card-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="card-content">
                        <div class="card-label">Anak Sekolah</div>
                        <div class="card-count">{{ $countAnak ?? 0 }}</div>
                    </div>
                    <div class="card-particles">
                        <div class="particle"></div>
                        <div class="particle"></div>
                        <div class="particle"></div>
                    </div>
                </a>
            </div>

            @if(request('sasaran'))
                <a href="{{ route('menu-harian.index') }}" class="btn-reset">
                    <div class="btn-ripple"></div>
                    <i class="fas fa-undo me-1"></i>Semua
                </a>
            @endif
        </div>

        <!-- Right Section: Search -->
        <div class="controls-right">
            <form action="{{ route('menu-harian.index') }}" method="GET" class="search-form">
                @if(request('sasaran'))
                    <input type="hidden" name="sasaran" value="{{ request('sasaran') }}">
                @endif
                
                <div class="search-input-group">
                    <div class="search-glow"></div>
                    <input type="text" name="search" class="search-input" 
                           placeholder="Cari data..." value="{{ request('search') }}">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        <div class="btn-hover-effect"></div>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('menu-harian.index', request('sasaran') ? ['sasaran' => request('sasaran')] : []) }}" 
                           class="clear-btn">
                            <i class="fas fa-times"></i>
                            <div class="btn-hover-effect"></div>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Search Results Info -->
@if(request('search'))
    <div class="alert alert-info">
        <div class="alert-glow"></div>
        <i class="fas fa-info-circle me-2"></i>
        Menampilkan hasil pencarian untuk: "<strong>{{ request('search') }}</strong>" 
        ({{ $menuHarians->count() }} data ditemukan)
    </div>
@endif

<!-- Table Container -->
<div class="table-container">
    <div class="table-header">
        <h3><i class="fas fa-utensils me-2"></i>Menu Harian</h3>
        <p>Daftar menu harian</p>
    </div>
    
    @if($menuHarians && $menuHarians->count() > 0)
    
    @php
    // ✅ BENAR - Function dideklarasikan SEBELUM loop dan dengan pengecekan
    if (!function_exists('parseNutritionInfo')) {
        function parseNutritionInfo($informasiGizi) {
            if (!$informasiGizi) {
                return [
                    'kalori' => 'N/A',
                    'protein' => 'N/A', 
                    'karbohidrat' => 'N/A',
                    'lemak' => 'N/A',
                    'total_kalori' => 'Data tidak tersedia'
                ];
            }
            
            $nutrition = [
                'kalori' => 'N/A',
                'protein' => 'N/A',
                'karbohidrat' => 'N/A', 
                'lemak' => 'N/A'
            ];
            
            // Parse Kalori
            if (preg_match('/kalori[:\s]*(\d+(?:\.\d+)?)/i', $informasiGizi, $matches)) {
                $nutrition['kalori'] = $matches[1] . ' kkal';
            }
            
            // Parse Protein
            if (preg_match('/protein[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i', $informasiGizi, $matches)) {
                $nutrition['protein'] = $matches[1] . 'g';
            }
            
            // Parse Karbohidrat
            if (preg_match('/(?:karbo|karbohidrat)[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i', $informasiGizi, $matches)) {
                $nutrition['karbohidrat'] = $matches[1] . 'g';
            }
            
            // Parse Lemak
            if (preg_match('/lemak[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i', $informasiGizi, $matches)) {
                $nutrition['lemak'] = $matches[1] . 'g';
            }
            
            // Extract total kalori
            if (preg_match('/(\d+(?:\.\d+)?)\s*(?:kkal|kal)/i', $informasiGizi, $matches)) {
                $nutrition['total_kalori'] = $matches[1] . ' kkal';
            } else {
                $nutrition['total_kalori'] = 'N/A';
            }
            
            return $nutrition;
        }
    }
    @endphp
    
    <table class="modern-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Menu</th>
                <th>Informasi Gizi</th>
                <th>Deskripsi Menu</th>
                <th>Sasaran</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($menuHarians as $index => $menu)
            @php
                // ✅ Sekarang hanya parsing data, bukan deklarasi function
                $nutritionData = parseNutritionInfo($menu->informasi_gizi);
            @endphp
            <tr>
                <td><div class="table-number">{{ $index + 1 }}</div></td>
                <td>
                    <div class="date-info">
                        <div class="date-day">{{ \Carbon\Carbon::parse($menu->tanggal)->format('d/m/Y') }}</div>
                        <div class="date-text">{{ \Carbon\Carbon::parse($menu->tanggal)->locale('id')->dayName }}</div>
                    </div>
                </td>
                <td><span class="divisi-badge">{{ $menu->menu }}</span></td>
                <td>
                    <div class="nutrition-summary" onclick="toggleNutrition({{ $menu->id }})">
                        <span class="total">Total: {{ $nutritionData['total_kalori'] }}</span>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="nutrition-details" id="nutrition-{{ $menu->id }}" style="display:none">
                        <div class="nutrition-item">🔥 Kalori: {{ $nutritionData['kalori'] }}</div>
                        <div class="nutrition-item">💪 Protein: {{ $nutritionData['protein'] }}</div>
                        <div class="nutrition-item">🌾 Karbo: {{ $nutritionData['karbohidrat'] }}</div>
                        <div class="nutrition-item">🥑 Lemak: {{ $nutritionData['lemak'] }}</div>
                    </div>
                </td>
                <td><div class="kegiatan-text">{!! nl2br(e($menu->deskripsi_resep)) !!}</div></td>
                <td>{{ $menu->sasaran }}</td>
                <td>
                    @if(auth()->user()->role === 'admin')
                    <div class="action-buttons">
                        <a href="{{ route('menu-harian.edit', $menu->id) }}" class="btn-action btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('menu-harian.destroy', $menu->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" title="Hapus" 
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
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
            <span>Total: {{ $menuHarians->count() }} menu</span>
        </div>
        <div class="last-update">
            Last updated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-utensils"></i>
        <h4>Belum Ada Menu</h4>
        <p>Tidak ada menu harian yang tersedia untuk ditampilkan</p>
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

/* Ultra Modern Tambah Menu Button */
.btn-add-menu {
    background: linear-gradient(135deg, #4285f4 0%, #7c3aed 50%, #00d4ff 100%);
    background-size: 200% 200%;
    border: none;
    border-radius: 16px;
    padding: 14px 28px;
    color: white;
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    box-shadow: 
        0 10px 30px rgba(66, 133, 244, 0.4),
        0 4px 15px rgba(124, 58, 237, 0.3),
        0 0 0 1px rgba(255,255,255,0.1) inset;
    position: relative;
    overflow: hidden;
    animation: gradientShift 3s ease infinite;
}

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

.btn-add-menu:hover .btn-shine {
    left: 100%;
}

.btn-add-menu:hover {
    transform: translateY(-3px) scale(1.02);
    color: white;
    text-decoration: none;
    box-shadow: 
        0 20px 50px rgba(66, 133, 244, 0.5),
        0 8px 30px rgba(124, 58, 237, 0.4),
        0 0 0 1px rgba(255,255,255,0.2) inset;
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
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
    min-width: 110px;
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
    font-size: 1.2rem;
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

/* Futuristic Reset Button */
.btn-reset {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    display: inline-flex;
    align-items: center;
    font-size: 0.9rem;
    backdrop-filter: blur(15px);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(255,255,255,0.1);
}

.btn-ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: scale(0);
    animation: ripple 0.6s linear;
    opacity: 0;
}

.btn-reset:active .btn-ripple {
    animation: ripple 0.6s linear;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

.btn-reset:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    border-color: rgba(255, 255, 255, 0.4);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.2);
}

/* Futuristic Search Section */
.controls-right {
    flex-shrink: 0;
}

.search-form {
    width: 100%;
}

.search-input-group {
    display: flex;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border-radius: 18px;
    padding: 6px;
    box-shadow: 
        0 10px 30px rgba(0,0,0,0.15),
        0 4px 15px rgba(255,255,255,0.1) inset;
    border: 1px solid rgba(255,255,255,0.15);
    width: 350px;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    overflow: hidden;
}

.search-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(66, 133, 244, 0.1), rgba(124, 58, 237, 0.1));
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: 18px;
}

.search-input-group:focus-within .search-glow {
    opacity: 1;
}

.search-input-group:focus-within {
    border-color: rgba(66, 133, 244, 0.5);
    box-shadow: 
        0 15px 40px rgba(66, 133, 244, 0.2),
        0 8px 25px rgba(124, 58, 237, 0.15),
        0 4px 15px rgba(255,255,255,0.15) inset;
    transform: translateY(-2px);
}

.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 14px 20px;
    background: transparent;
    color: white;
    font-size: 0.95rem;
    border-radius: 12px;
    font-weight: 500;
    position: relative;
    z-index: 2;
}

.search-input::placeholder {
    color: rgba(255,255,255,0.6);
    font-weight: 400;
}

.search-btn, .clear-btn {
    border: none;
    border-radius: 12px;
    padding: 14px 16px;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    background: rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 48px;
    margin-left: 6px;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
}

.btn-hover-effect {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
}

.search-btn:hover .btn-hover-effect {
    width: 100px;
    height: 100px;
    background: rgba(66, 133, 244, 0.4);
}

.clear-btn:hover .btn-hover-effect {
    width: 100px;
    height: 100px;
    background: rgba(239, 68, 68, 0.4);
}

.search-btn:hover {
    background: rgba(66, 133, 244, 0.3);
    color: white;
    transform: scale(1.05);
}

.clear-btn:hover {
    background: rgba(239, 68, 68, 0.3);
    color: white;
    text-decoration: none;
    transform: scale(1.05);
}

/* Stunning Alert Info */
.alert-info {
    background: linear-gradient(135deg, rgba(66, 133, 244, 0.9), rgba(124, 58, 237, 0.9));
    color: white;
    border: none;
    border-radius: 18px;
    margin-bottom: 1.5rem;
    padding: 1.2rem 1.8rem;
    backdrop-filter: blur(15px);
    box-shadow: 
        0 10px 30px rgba(66, 133, 244, 0.3),
        0 4px 15px rgba(255,255,255,0.1) inset;
    position: relative;
    overflow: hidden;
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

/* Responsive Design with Enhanced Mobile Experience */
@media (max-width: 768px) {
    .action-section {
        padding: 2rem;
    }
    
    .controls-row {
        flex-direction: column;
        gap: 2rem;
    }
    
    .controls-left {
        flex-direction: column;
        width: 100%;
        gap: 1.5rem;
    }
    
    .controls-right {
        width: 100%;
    }
    
    .search-input-group {
        width: 100%;
    }
    
    .summary-cards {
        justify-content: center;
        flex-wrap: wrap;
        width: 100%;
        gap: 1.2rem;
    }
    
    .btn-add-menu {
        align-self: center;
    }
    
    .summary-card {
        min-width: 120px;
        padding: 1.5rem 1.8rem;
    }
}

@media (max-width: 576px) {
    .action-section {
        padding: 1.5rem;
        border-radius: 20px;
    }
    
    .summary-card {
        min-width: 110px;
        padding: 1.3rem 1.5rem;
    }
    
    .card-count {
        font-size: 1.9rem;
    }
    
    .card-label {
        font-size: 0.75rem;
    }
    
    .btn-add-menu {
        padding: 12px 24px;
        font-size: 0.9rem;
    }
}

/* Performance optimizations */
* {
    will-change: auto;
}

.summary-card:hover,
.btn-add-menu:hover,
.search-input-group:focus-within {
    will-change: transform, box-shadow;
}

/* Perbaikan untuk Menu Name - lebih menarik dan tidak terpotong */
.divisi-badge {
    color: white;
    padding: 15px 25px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 1rem;
    display: inline-block;
    min-width: 180px;
    max-width: 220px;
    text-align: center;
    line-height: 1.2;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    transition: all 0.3s ease;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    position: relative;
    overflow: hidden;
}

.divisi-badge::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s cubic-bezier(0.23, 1, 0.32, 1);
}

/* Perbaikan untuk Nutrition Summary - dropdown yang lebih menarik */
.nutrition-summary {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    padding: 15px 20px;
    border-radius: 15px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
    min-width: 160px;
}

.nutrition-summary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s;
}

.nutrition-summary:hover::before {
    left: 100%;
}

.nutrition-summary:hover {
    background: linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%);
    border-color: #07024bff;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(137, 160, 236, 0.2);
}

.nutrition-summary.active {
    background: linear-gradient(135deg, #10127aff 0%, #6281dfff 100%);
    color: white;
    border-color: #07024bff;
    box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);
}

.total {
    font-weight: 700;
    font-size: 1.1rem;
    color: #1e293b;
    transition: color 0.3s ease;
}

.nutrition-summary.active .total {
    color: white;
}

.nutrition-item.full-text {
    white-space: pre-line;
    line-height: 1.6;
    text-align: left;
    padding: 15px 20px;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border-radius: 8px;
    margin: 5px;
}

/* Toggle Icon yang lebih menarik dengan circular background */
.toggle-icon {
    width: 35px;
    height: 35px;
    background: linear-gradient(135deg, #10127aff 0%, #6281dfff 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    color: white;
    font-size: 1rem;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.nutrition-summary:hover .toggle-icon {
    transform: translateY(-2px) scale(1.1);
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
}

.nutrition-summary.active .toggle-icon {
    transform: rotate(180deg) scale(1.05);
    background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
    color: #10127aff;
    box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
    border-color: rgba(99, 102, 241, 0.3);
}

/* Nutrition Details dengan animasi smooth */
.nutrition-details {
    margin-top: 15px;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border-radius: 15px;
    padding: 0;
    display: none;
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid #e2e8f0;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.nutrition-details.show {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

.nutrition-item {
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 0.95rem;
    color: #475569;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.3s ease;
}

.nutrition-item:hover {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    color: #0f172a;
    transform: translateX(5px);
}

.nutrition-item:last-child {
    border-bottom: none;
}

/* JavaScript untuk smooth animation */
.nutrition-details-script {
    /* Ditambahkan melalui JavaScript untuk smooth show/hide */
}
</style>

<script>
function toggleNutrition(menuId) {
    const details = document.getElementById('nutrition-' + menuId);
    const summary = details.previousElementSibling;
    
    // Close all other nutrition details first
    document.querySelectorAll('.nutrition-details').forEach(el => {
        if (el.id !== 'nutrition-' + menuId) {
            el.classList.remove('show');
            el.previousElementSibling.classList.remove('active');
            el.style.display = 'none';
        }
    });
    
    // Toggle current nutrition details with smooth animation
    if (details.classList.contains('show')) {
        details.classList.remove('show');
        summary.classList.remove('active');
        
        // Hide after animation completes
        setTimeout(() => {
            details.style.display = 'none';
        }, 400);
    } else {
        details.style.display = 'block';
        summary.classList.add('active');
        
        // Force reflow then add show class for animation
        details.offsetHeight; 
        
        setTimeout(() => {
            details.classList.add('show');
        }, 10);
    }
}

// Add enhanced hover effects on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add ripple effect to menu badges
    document.querySelectorAll('.divisi-badge').forEach(badge => {
        badge.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple-effect');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});
</script>

@endsection