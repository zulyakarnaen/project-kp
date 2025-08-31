@if($data && $data->count() > 0)
<table class="modern-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Menu</th>
            <th>Informasi Gizi</th>
            <th>Sasaran</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $item)
        <tr>
            <td data-label="No"><div class="table-number">{{ $data->firstItem() + $index }}</div></td>
            <td data-label="Tanggal">
                <div class="date-info">
                    <div class="date-day">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</div>
                    <div class="date-text">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->dayName }}</div>
                </div>
            </td>
            <td data-label="Menu">
                <div class="menu-display">
                    <span class="menu-badge">{{ $item->menu ?? 'N/A' }}</span>
                    @if($item->kategori_menu)
                        <div class="menu-category">
                            <i class="fas fa-tag me-1"></i>{{ $item->kategori_menu }}
                        </div>
                    @endif
                </div>
            </td>
            <td data-label="Informasi Gizi">
                <div class="nutrition-info" onclick="toggleNutrition({{ $item->id }})">
                    <div class="nutrition-summary">
                        @php
                            $kalori = 'N/A';
                            $protein = 'N/A';
                            $karbohidrat = 'N/A';
                            $lemak = 'N/A';
                            
                            if ($item->informasi_gizi) {
                                // Extract calories
                                if (preg_match('/(\d+(?:\.\d+)?)\s*(?:kkal|kal)/i', $item->informasi_gizi, $matches)) {
                                    $kalori = $matches[1] . ' kkal';
                                }
                                
                                // Extract protein
                                if (preg_match('/protein[:\s]+(\d+(?:\.\d+)?)\s*g/i', $item->informasi_gizi, $matches)) {
                                    $protein = $matches[1] . 'g';
                                }
                                
                                // Extract carbs
                                if (preg_match('/karbo[hidrat]*[:\s]+(\d+(?:\.\d+)?)\s*g/i', $item->informasi_gizi, $matches)) {
                                    $karbohidrat = $matches[1] . 'g';
                                }
                                
                                // Extract fat
                                if (preg_match('/lemak[:\s]+(\d+(?:\.\d+)?)\s*g/i', $item->informasi_gizi, $matches)) {
                                    $lemak = $matches[1] . 'g';
                                }
                            }
                        @endphp
                        
                        <div class="nutrition-quick-stats">
                            <div class="quick-stat">
                                <span class="stat-label">Kalori</span>
                                <span class="stat-value">{{ $kalori }}</span>
                            </div>
                            <div class="quick-stat">
                                <span class="stat-label">Protein</span>
                                <span class="stat-value">{{ $protein }}</span>
                            </div>
                        </div>
                        
                        <div class="nutrition-toggle">
                            <i class="fas fa-chevron-down toggle-icon"></i>
                            <small>Detail Lengkap</small>
                        </div>
                    </div>
                    
                    <div class="nutrition-details" id="nutrition-{{ $item->id }}" style="display:none">
                        <div class="nutrition-full">
                            <div class="nutrition-grid">
                                <div class="nutrition-item">
                                    <div class="nutrition-label">
                                        <i class="fas fa-fire text-danger me-1"></i>Kalori
                                    </div>
                                    <div class="nutrition-value">{{ $kalori }}</div>
                                </div>
                                <div class="nutrition-item">
                                    <div class="nutrition-label">
                                        <i class="fas fa-dumbbell text-primary me-1"></i>Protein
                                    </div>
                                    <div class="nutrition-value">{{ $protein }}</div>
                                </div>
                                <div class="nutrition-item">
                                    <div class="nutrition-label">
                                        <i class="fas fa-bread-slice text-warning me-1"></i>Karbohidrat
                                    </div>
                                    <div class="nutrition-value">{{ $karbohidrat }}</div>
                                </div>
                                <div class="nutrition-item">
                                    <div class="nutrition-label">
                                        <i class="fas fa-oil-can text-success me-1"></i>Lemak
                                    </div>
                                    <div class="nutrition-value">{{ $lemak }}</div>
                                </div>
                            </div>
                            
                            @if($item->informasi_gizi && $item->informasi_gizi !== 'N/A')
                                <div class="nutrition-raw">
                                    <h6><i class="fas fa-info-circle me-1"></i>Informasi Lengkap:</h6>
                                    <p>{{ $item->informasi_gizi }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </td>
            <td data-label="Sasaran">
                <div class="target-display">
                    <span class="target-badge">{{ $item->sasaran ?? 'N/A' }}</span>
                    @if($item->jumlah_porsi)
                        <div class="portion-info">
                            <i class="fas fa-utensils me-1"></i>{{ $item->jumlah_porsi }} porsi
                        </div>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<style>
/* Menu Table Specific Styles */
.menu-display {
    text-align: center;
}

.menu-category {
    margin-top: 0.5rem;
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 500;
}

.nutrition-info {
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0.5rem;
    border-radius: 8px;
}

.nutrition-info:hover {
    background: rgba(66, 133, 244, 0.05);
}

.nutrition-summary {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
}

.nutrition-quick-stats {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.quick-stat {
    text-align: center;
    padding: 0.5rem;
    background: rgba(66, 133, 244, 0.1);
    border-radius: 8px;
    min-width: 80px;
}

.stat-label {
    display: block;
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value {
    display: block;
    font-size: 0.9rem;
    font-weight: 700;
    color: #1e293b;
    margin-top: 0.2rem;
}

.nutrition-toggle {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    color: #4285f4;
    font-weight: 600;
    font-size: 0.8rem;
}

.toggle-icon {
    transition: transform 0.3s ease;
}

.nutrition-info[data-expanded="true"] .toggle-icon {
    transform: rotate(180deg);
}

.nutrition-details {
    margin-top: 1rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    animation: slideDown 0.3s ease;
}

.nutrition-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.nutrition-item {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.nutrition-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 0.5rem;
}

.nutrition-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
}

.nutrition-raw {
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
}

.nutrition-raw h6 {
    color: #1e293b;
    font-weight: 700;
    margin-bottom: 0.8rem;
    font-size: 0.9rem;
}

.nutrition-raw p {
    color: #475569;
    line-height: 1.5;
    margin: 0;
    font-size: 0.9rem;
}

.target-display {
    text-align: center;
}

.portion-info {
    margin-top: 0.5rem;
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Responsive adjustments for menu table */
@media (max-width: 768px) {
    .nutrition-quick-stats {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .quick-stat {
        min-width: auto;
    }
    
    .nutrition-grid {
        grid-template-columns: 1fr 1fr;
        gap: 0.8rem;
    }
    
    .nutrition-item {
        padding: 0.8rem;
    }
}

@media (max-width: 576px) {
    .nutrition-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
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
</script>
@else
<div class="empty-state">
    <i class="fas fa-utensils"></i>
    <h4>Belum Ada Data Menu Harian</h4>
    <p>Tidak ada data menu harian yang tersedia untuk ditampilkan 
        @if($filter !== 'all')
            dengan filter <strong>{{ ucfirst($filter) }}</strong>
        @endif
    </p>
    <div class="empty-actions">
        @if($filter !== 'all')
            <a href="{{ route('laporan.index', ['report_type' => 'menu_harian', 'filter' => 'all']) }}" class="btn-empty-action">
                <div class="btn-shine"></div>
                <i class="fas fa-list me-1"></i>Lihat Semua Data
            </a>
        @endif
        <a href="{{ route('laporan.index', ['report_type' => 'menu_harian']) }}" class="btn-empty-action">
            <div class="btn-shine"></div>
            <i class="fas fa-refresh me-1"></i>Reset Filter
        </a>
    </div>
</div>
@endif