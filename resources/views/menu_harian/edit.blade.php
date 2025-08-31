@extends('layouts.app')

@section('page-title', 'Edit Menu Harian')

@section('content')

<!-- Main Form Container -->
<div class="form-container">
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div class="header-text">
                <h2>Edit Menu Harian</h2>
                <p>Ubah data menu harian yang sudah ada</p>
            </div>
        </div>
        <div class="header-decoration">
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
        </div>
    </div>

    <form action="{{ route('menu-harian.update', $menuHarian->id) }}" method="POST" class="modern-form">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <!-- Left Column -->
            <div class="form-column">
                <!-- Tanggal -->
                <div class="form-group">
                    <label for="tanggal" class="form-label">
                        <i class="fas fa-calendar-alt me-2"></i>Tanggal Menu
                    </label>
                    <div class="input-wrapper">
                        <input type="date" 
                               class="form-input @error('tanggal') is-invalid @enderror" 
                               id="tanggal" 
                               name="tanggal" 
                               value="{{ old('tanggal', $menuHarian->tanggal) }}" 
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('tanggal')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Menu -->
                <div class="form-group">
                    <label for="menu" class="form-label">
                        <i class="fas fa-utensils me-2"></i>Nama Menu
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="form-input @error('menu') is-invalid @enderror" 
                               id="menu" 
                               name="menu" 
                               value="{{ old('menu', $menuHarian->menu) }}" 
                               placeholder="Contoh: Nasi Gudeg Ayam"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('menu')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Sasaran -->
                <div class="form-group">
                    <label for="sasaran" class="form-label">
                        <i class="fas fa-users me-2"></i>Sasaran
                    </label>
                    <div class="select-wrapper">
                        <select class="form-select @error('sasaran') is-invalid @enderror" 
                                id="sasaran" 
                                name="sasaran" 
                                required>
                            <option value="">Pilih Sasaran</option>
                            <option value="3B" {{ old('sasaran', $menuHarian->sasaran) == '3B' ? 'selected' : '' }}>3B (Balita, Bumil, Busui)</option>
                            <option value="Anak Sekolah" {{ old('sasaran', $menuHarian->sasaran) == 'Anak Sekolah' ? 'selected' : '' }}>Anak Sekolah</option>
                        </select>
                        <div class="select-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="input-glow"></div>
                    </div>
                    @error('sasaran')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-column">
                <!-- Informasi Gizi -->
                <div class="form-group">
                    <label for="informasi_gizi" class="form-label">
                        <i class="fas fa-leaf me-2"></i>Informasi Gizi
                    </label>
                    <div class="textarea-wrapper">
                        <textarea class="form-textarea @error('informasi_gizi') is-invalid @enderror" 
                                  id="informasi_gizi" 
                                  name="informasi_gizi" 
                                  rows="4"
                                  placeholder="Contoh: Kalori: 450 kkal&#10;Protein: 25g&#10;Karbohidrat: 55g&#10;Lemak: 12g"
                                  required>{{ old('informasi_gizi', $menuHarian->informasi_gizi) }}</textarea>
                        <div class="input-glow"></div>
                    </div>
                    @error('informasi_gizi')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Deskripsi Resep -->
                <div class="form-group">
                    <label for="deskripsi_resep" class="form-label">
                        <i class="fas fa-file-alt me-2"></i>Deskripsi Menu
                    </label>
                    <div class="textarea-wrapper">
                        <textarea class="form-textarea @error('deskripsi_resep') is-invalid @enderror" 
                                  id="deskripsi_resep" 
                                  name="deskripsi_resep" 
                                  rows="6"
                                  placeholder="Masukkan deskripsi menu..."
                                  required>{{ old('deskripsi_resep', $menuHarian->deskripsi_resep) }}</textarea>
                        <div class="input-glow"></div>
                        <div class="textarea-counter">
                            <span id="char-count">{{ strlen($menuHarian->deskripsi_resep) }}</span> karakter
                        </div>
                    </div>
                    @error('deskripsi_resep')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Current Data Info -->
        <div class="current-data-info">
            <div class="info-header">
                <i class="fas fa-info-circle me-2"></i>
                <span>Data Saat Ini</span>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Tanggal</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($menuHarian->tanggal)->format('d/m/Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Hari</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($menuHarian->tanggal)->locale('id')->dayName }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Sasaran</div>
                    <div class="info-value">{{ $menuHarian->sasaran }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Terakhir Update</div>
                    <div class="info-value">{{ $menuHarian->updated_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-actions">
            <div class="actions-left">
                <div class="form-info">
                    <i class="fas fa-edit me-2"></i>
                    <span>Perubahan akan mengganti data yang sudah ada</span>
                </div>
            </div>
            <div class="actions-right">
                <a href="{{ route('menu-harian.index') }}" class="btn-cancel">
                    <div class="btn-ripple"></div>
                    <i class="fas fa-times me-2"></i>Batal
                </a>
                <button type="submit" class="btn-submit">
                    <div class="btn-shine"></div>
                    <i class="fas fa-save me-2"></i>Update Menu
                </button>
            </div>
        </div>
    </form>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* Breadcrumb Section */
.breadcrumb-section {
    margin-bottom: 2rem;
}

.breadcrumb-modern {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(15px);
    border-radius: 16px;
    padding: 1rem 1.5rem;
    margin: 0;
    border: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.breadcrumb-modern .breadcrumb-item a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.breadcrumb-modern .breadcrumb-item a:hover {
    color: #4285f4;
}

.breadcrumb-modern .breadcrumb-item.active {
    color: white;
    font-weight: 600;
}

.breadcrumb-modern .breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: rgba(255,255,255,0.5);
    font-weight: bold;
    font-size: 1.2rem;
}

/* Main Form Container */
.form-container {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(25px);
    border-radius: 24px;
    padding: 0;
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 
        0 20px 40px rgba(0,0,0,0.15),
        0 8px 32px rgba(255,255,255,0.05) inset;
    overflow: hidden;
    position: relative;
}

.form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #f59e0b, #ef4444, #8b5cf6);
    animation: editGlow 3s ease-in-out infinite;
}

@keyframes editGlow {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 1; }
}

/* Form Header - Edit Version */
.form-header {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(239, 68, 68, 0.15));
    padding: 2.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.header-content {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
    animation: editPulse 2s infinite;
}

@keyframes editPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.header-text h2 {
    font-size: 2rem;
    font-weight: 800;
    color: white;
    margin: 0;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.header-text p {
    color: rgba(255,255,255,0.8);
    margin: 0.5rem 0 0 0;
    font-size: 1rem;
}

.header-decoration {
    display: flex;
    gap: 0.5rem;
}

.decoration-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    animation: dotPulse 2s infinite;
}

.decoration-dot:nth-child(2) { animation-delay: 0.3s; }
.decoration-dot:nth-child(3) { animation-delay: 0.6s; }

@keyframes dotPulse {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.2); }
}

/* Modern Form */
.modern-form {
    padding: 2.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2.5rem;
    margin-bottom: 2.5rem;
}

.form-column {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

/* Form Groups */
.form-group {
    position: relative;
}

.form-label {
    display: flex;
    align-items: center;
    font-weight: 700;
    color: white;
    margin-bottom: 0.8rem;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-label i {
    color: #f59e0b;
}

/* Input Styles */
.input-wrapper, .textarea-wrapper, .select-wrapper {
    position: relative;
    width: 100%;
}

.form-input, .form-textarea, .form-select {
    width: 100%;
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255,255,255,0.15);
    border-radius: 16px;
    padding: 16px 20px;
    color: white;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
    z-index: 2;
}

.form-input:focus, .form-textarea:focus, .form-select:focus {
    outline: none;
    border-color: #f59e0b;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 
        0 0 0 4px rgba(245, 158, 11, 0.2),
        0 8px 25px rgba(245, 158, 11, 0.15);
    transform: translateY(-2px);
}

.form-input::placeholder, .form-textarea::placeholder {
    color: rgba(255,255,255,0.5);
}

.input-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(239, 68, 68, 0.1));
    border-radius: 16px;
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 1;
}

.input-wrapper:focus-within .input-glow,
.textarea-wrapper:focus-within .input-glow,
.select-wrapper:focus-within .input-glow {
    opacity: 1;
}

/* Select Styles */
.select-wrapper {
    position: relative;
}

.form-select {
    appearance: none;
    cursor: pointer;
    padding-right: 50px;
}

.select-arrow {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.6);
    pointer-events: none;
    z-index: 3;
    transition: all 0.3s ease;
}

.form-select:focus + .select-arrow {
    color: #f59e0b;
    transform: translateY(-50%) rotate(180deg);
}

/* Textarea Counter */
.textarea-counter {
    position: absolute;
    bottom: 12px;
    right: 16px;
    color: rgba(255,255,255,0.5);
    font-size: 0.85rem;
    background: rgba(0,0,0,0.3);
    padding: 4px 8px;
    border-radius: 8px;
    backdrop-filter: blur(5px);
}

/* Current Data Info Section */
.current-data-info {
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.2);
    border-radius: 18px;
    padding: 1.5rem;
    margin-bottom: 2.5rem;
    backdrop-filter: blur(10px);
}

.info-header {
    display: flex;
    align-items: center;
    color: #fbbf24;
    font-weight: 700;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 1rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.info-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    padding: 1rem;
    border: 1px solid rgba(255,255,255,0.1);
}

.info-label {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.7);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.info-value {
    color: white;
    font-weight: 700;
    font-size: 0.95rem;
}

/* Error Messages */
.error-message {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    font-weight: 500;
}

.form-input.is-invalid, .form-textarea.is-invalid, .form-select.is-invalid {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.actions-left {
    flex: 1;
}

.form-info {
    color: rgba(255,255,255,0.7);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.form-info i {
    color: #f59e0b;
}

.actions-right {
    display: flex;
    gap: 1rem;
}

/* Buttons */
.btn-cancel {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 16px;
    padding: 14px 24px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    display: flex;
    align-items: center;
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
}

.btn-ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: scale(0);
    pointer-events: none;
}

.btn-cancel:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.15);
}

.btn-submit {
    background: linear-gradient(135deg, #f59e0b 0%, #ef4444 50%, #8b5cf6 100%);
    background-size: 200% 200%;
    border: none;
    border-radius: 16px;
    padding: 14px 28px;
    color: white;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    display: flex;
    align-items: center;
    box-shadow: 
        0 10px 30px rgba(245, 158, 11, 0.4),
        0 4px 15px rgba(239, 68, 68, 0.3);
    position: relative;
    overflow: hidden;
    animation: editGradientShift 3s ease infinite;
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

.btn-submit:hover .btn-shine {
    left: 100%;
}

.btn-submit:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 20px 50px rgba(245, 158, 11, 0.5),
        0 8px 30px rgba(239, 68, 68, 0.4);
}

@keyframes editGradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .form-header {
        padding: 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .header-content {
        flex-direction: column;
        text-align: center;
    }
    
    .header-decoration {
        justify-content: center;
    }
    
    .modern-form {
        padding: 2rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1.5rem;
        text-align: center;
    }
    
    .actions-right {
        justify-content: center;
        width: 100%;
    }
    
    .btn-cancel, .btn-submit {
        flex: 1;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .form-header {
        padding: 1.5rem;
    }
    
    .modern-form {
        padding: 1.5rem;
    }
    
    .header-text h2 {
        font-size: 1.5rem;
    }
    
    .form-column {
        gap: 1.5rem;
    }
    
    .form-grid {
        margin-bottom: 2rem;
    }
    
    .current-data-info {
        padding: 1.2rem;
    }
}

/* Loading Animation for Submit */
.btn-submit.loading {
    pointer-events: none;
    opacity: 0.8;
}

.btn-submit.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid transparent;
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    right: 20px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for textarea
    const deskripsiTextarea = document.getElementById('deskripsi_resep');
    const charCount = document.getElementById('char-count');
    
    if (deskripsiTextarea && charCount) {
        function updateCharCount() {
            charCount.textContent = deskripsiTextarea.value.length;
        }
        
        deskripsiTextarea.addEventListener('input', updateCharCount);
        // Initial count sudah diset dari server
    }
    
    // Form submission loading state
    const submitBtn = document.querySelector('.btn-submit');
    const form = document.querySelector('.modern-form');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });
    }
    
    // Ripple effect for cancel button
    const cancelBtn = document.querySelector('.btn-cancel');
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function(e) {
            const ripple = this.querySelector('.btn-ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.animation = 'ripple 0.6s linear';
            
            setTimeout(() => {
                ripple.style.animation = '';
            }, 600);
        });
    }

    // Auto-save indication (optional)
    let changesMade = false;
    const formInputs = document.querySelectorAll('.form-input, .form-textarea, .form-select');
    
    formInputs.forEach(input => {
        input.addEventListener('change', function() {
            changesMade = true;
        });
    });

    // Warn user before leaving if changes made
    window.addEventListener('beforeunload', function(e) {
        if (changesMade) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Reset changes flag when form submitted
    if (form) {
        form.addEventListener('submit', function() {
            changesMade = false;
        });
    }
});
</script>

<script>
function toggleNutrition(id) {
    const details = document.getElementById('nutrition-' + id);
    const icon = document.getElementById('toggle-' + id);
    
    if (details.style.display === 'none' || details.style.display === '') {
        details.style.display = 'grid';
        icon.classList.add('rotated');
    } else {
        details.style.display = 'none';
        icon.classList.remove('rotated');
    }
}

// Auto-update preview saat textarea berubah
document.getElementById('informasi_gizi').addEventListener('input', function() {
    const text = this.value;
    updateNutritionPreview(text);
});

function updateNutritionPreview(text) {
    // Parse nutrition dari text
    const nutrition = {
        kalori: 'N/A',
        protein: 'N/A',
        karbohidrat: 'N/A',
        lemak: 'N/A',
        total_kalori: 'N/A'
    };
    
    // Parse Kalori
    const kaloriMatch = text.match(/kalori[:\s]*(\d+(?:\.\d+)?)/i);
    if (kaloriMatch) {
        nutrition.kalori = kaloriMatch[1] + ' kkal';
        nutrition.total_kalori = kaloriMatch[1] + ' kkal';
    }
    
    // Parse Protein
    const proteinMatch = text.match(/protein[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i);
    if (proteinMatch) {
        nutrition.protein = proteinMatch[1] + 'g';
    }
    
    // Parse Karbohidrat
    const karboMatch = text.match(/(?:karbo|karbohidrat)[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i);
    if (karboMatch) {
        nutrition.karbohidrat = karboMatch[1] + 'g';
    }
    
    // Parse Lemak
    const lemakMatch = text.match(/lemak[:\s]*(\d+(?:\.\d+)?)(?:g|gr)?/i);
    if (lemakMatch) {
        nutrition.lemak = lemakMatch[1] + 'g';
    }
    
    // Update preview elements
    document.querySelector('.total').innerHTML = `<i class="fas fa-eye me-2"></i>Preview: ${nutrition.total_kalori}`;
    document.querySelector('#nutrition-preview .nutrition-item:nth-child(1)').textContent = `🔥 Kalori: ${nutrition.kalori}`;
    document.querySelector('#nutrition-preview .nutrition-item:nth-child(2)').textContent = `💪 Protein: ${nutrition.protein}`;
    document.querySelector('#nutrition-preview .nutrition-item:nth-child(3)').textContent = `🌾 Karbo: ${nutrition.karbohidrat}`;
    document.querySelector('#nutrition-preview .nutrition-item:nth-child(4)').textContent = `🥑 Lemak: ${nutrition.lemak}`;
}
</script>

@endsection