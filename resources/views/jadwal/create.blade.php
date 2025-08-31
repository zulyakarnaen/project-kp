@extends('layouts.app')

@section('page-title', 'Tambah Jadwal Baru')

@section('content')

<!-- Main Form Container -->
<div class="form-container">
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div class="header-text">
                <h2>Tambah Jadwal Baru</h2>
                <p>Isi form di bawah untuk menambahkan jadwal kegiatan baru</p>
            </div>
        </div>
        <div class="header-decoration">
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="success-message">
            <div class="success-content">
                <i class="fas fa-check-circle me-2"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <form action="{{ route('jadwal.store') }}" method="POST" class="modern-form">
        @csrf
        
        <div class="form-grid">
            <!-- Left Column -->
            <div class="form-column">
                <!-- Tanggal -->
                <div class="form-group">
                    <label for="hari_tanggal" class="form-label">
                        <i class="fas fa-calendar-alt me-2"></i>Tanggal
                    </label>
                    <div class="input-wrapper">
                        <input type="date" 
                               class="form-input @error('hari_tanggal') is-invalid @enderror" 
                               id="hari_tanggal" 
                               name="hari_tanggal" 
                               value="{{ old('hari_tanggal') }}" 
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('hari_tanggal')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Waktu -->
                <div class="form-group">
                    <label for="waktu" class="form-label">
                        <i class="fas fa-clock me-2"></i>Waktu
                    </label>
                    <div class="input-wrapper">
                        <input type="time" 
                               class="form-input @error('waktu') is-invalid @enderror" 
                               id="waktu" 
                               name="waktu" 
                               value="{{ old('waktu') }}" 
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('waktu')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-column">
                <!-- Divisi -->
                <div class="form-group">
                    <label for="divisi" class="form-label">
                        <i class="fas fa-building me-2"></i>Divisi
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="form-input @error('divisi') is-invalid @enderror" 
                               id="divisi" 
                               name="divisi" 
                               value="{{ old('divisi') }}" 
                               placeholder="Contoh: IT Support, Marketing, HR"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('divisi')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Nama Petugas -->
                <div class="form-group">
                    <label for="nama_petugas" class="form-label">
                        <i class="fas fa-user me-2"></i>Nama Petugas
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="form-input @error('nama_petugas') is-invalid @enderror" 
                               id="nama_petugas" 
                               name="nama_petugas" 
                               value="{{ old('nama_petugas') }}" 
                               placeholder="Masukkan nama petugas"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('nama_petugas')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Kegiatan -->
                <div class="form-group">
                    <label for="kegiatan_harian" class="form-label">
                        <i class="fas fa-tasks me-2"></i>Kegiatan Harian
                    </label>
                    <div class="textarea-wrapper">
                        <textarea class="form-textarea @error('kegiatan_harian') is-invalid @enderror" 
                                  id="kegiatan_harian" 
                                  name="kegiatan_harian" 
                                  rows="4"
                                  placeholder="Deskripsikan kegiatan yang akan dilakukan..."
                                  required>{{ old('kegiatan_harian') }}</textarea>
                        <div class="input-glow"></div>
                        <div class="textarea-counter">
                            <span id="char-count">0</span> karakter
                        </div>
                    </div>
                    @error('kegiatan_harian')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-actions">
            <div class="actions-left">
                <div class="form-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <span>Pastikan semua data sudah benar sebelum menyimpan</span>
                </div>
            </div>
            <div class="actions-right">
                <a href="{{ route('jadwal.index') }}" class="btn-cancel">
                    <div class="btn-ripple"></div>
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn-submit">
                    <div class="btn-shine"></div>
                    <i class="fas fa-save me-2"></i>Simpan Jadwal
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Tips Section -->
<div class="form-container tips-container">
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon tips-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="header-text">
                <h2>Tips Pengisian Form</h2>
                <p>Panduan untuk mengisi form jadwal dengan benar</p>
            </div>
        </div>
    </div>
    
    <div class="tips-content">
        <div class="tips-grid">
            <div class="tip-item">
                <div class="tip-icon">📅</div>
                <div class="tip-text">
                    <strong>Tanggal:</strong> Pilih tanggal kegiatan akan dilaksanakan
                </div>
            </div>
            <div class="tip-item">
                <div class="tip-icon">⏰</div>
                <div class="tip-text">
                    <strong>Waktu:</strong> Tentukan jam mulai kegiatan (format 24 jam)
                </div>
            </div>
            <div class="tip-item">
                <div class="tip-icon">🏢</div>
                <div class="tip-text">
                    <strong>Divisi:</strong> Sebutkan divisi/departemen yang bertanggung jawab
                </div>
            </div>
            <div class="tip-item">
                <div class="tip-icon">👤</div>
                <div class="tip-text">
                    <strong>Petugas:</strong> Nama lengkap petugas yang bertugas
                </div>
            </div>
            <div class="tip-item">
                <div class="tip-icon">📋</div>
                <div class="tip-text">
                    <strong>Kegiatan:</strong> Jelaskan detail kegiatan secara ringkas dan jelas
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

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
    margin-bottom: 2rem;
}

.form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4285f4, #7c3aed, #00d4ff);
    animation: headerGlow 3s ease-in-out infinite;
}

@keyframes headerGlow {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 1; }
}

/* Form Header */
.form-header {
    background: linear-gradient(135deg, rgba(66, 133, 244, 0.15), rgba(124, 58, 237, 0.15));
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
    background: linear-gradient(135deg, #4285f4, #7c3aed);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 8px 25px rgba(66, 133, 244, 0.4);
    animation: pulse 2s infinite;
}

.tips-icon {
    background: linear-gradient(135deg, #f59e0b, #f97316);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
}

@keyframes pulse {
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

/* Success Message */
.success-message {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(22, 163, 74, 0.15));
    border: 1px solid rgba(34, 197, 94, 0.3);
    border-radius: 16px;
    padding: 1rem 1.5rem;
    margin: 2rem 2.5rem 0 2.5rem;
    backdrop-filter: blur(10px);
}

.success-content {
    display: flex;
    align-items: center;
    color: #22c55e;
    font-weight: 600;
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
    color: #4285f4;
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
    border-color: #4285f4;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 
        0 0 0 4px rgba(66, 133, 244, 0.2),
        0 8px 25px rgba(66, 133, 244, 0.15);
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
    background: linear-gradient(135deg, rgba(66, 133, 244, 0.1), rgba(124, 58, 237, 0.1));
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
    color: #4285f4;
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
    color: #4285f4;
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
    background: linear-gradient(135deg, #4285f4 0%, #7c3aed 50%, #00d4ff 100%);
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
        0 10px 30px rgba(66, 133, 244, 0.4),
        0 4px 15px rgba(124, 58, 237, 0.3);
    position: relative;
    overflow: hidden;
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
        0 20px 50px rgba(66, 133, 244, 0.5),
        0 8px 30px rgba(124, 58, 237, 0.4);
}

/* Tips Container */
.tips-container {
    margin-top: 2rem;
}

.tips-content {
    padding: 2.5rem;
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.tip-item {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
    transition: all 0.3s ease;
}

.tip-item:hover {
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
}

.tip-icon {
    font-size: 1.5rem;
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.tip-text {
    color: rgba(255,255,255,0.9);
    line-height: 1.5;
    flex: 1;
}

.tip-text strong {
    color: #4285f4;
    font-weight: 700;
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
    
    .modern-form, .tips-content {
        padding: 2rem;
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
    
    .tips-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .success-message {
        margin: 2rem;
    }
}

@media (max-width: 576px) {
    .form-header {
        padding: 1.5rem;
    }
    
    .modern-form, .tips-content {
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
    
    .tip-item {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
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
    // Auto-set current date if no date selected
    const dateInput = document.getElementById('hari_tanggal');
    if (dateInput && !dateInput.value) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.value = today;
    }

    // Character counter for textarea
    const kegiatanTextarea = document.getElementById('kegiatan_harian');
    const charCount = document.getElementById('char-count');
    
    if (kegiatanTextarea && charCount) {
        function updateCharCount() {
            charCount.textContent = kegiatanTextarea.value.length;
        }
        
        kegiatanTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
    }
    
    // Form submission loading state
    const submitBtn = document.querySelector('.btn-submit');
    const form = document.querySelector('.modern-form');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (isValid) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
            } else {
                e.preventDefault();
                // Show validation message
                const firstInvalid = this.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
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
    
    // Enhanced form validation with visual feedback
    const formInputs = document.querySelectorAll('.form-input, .form-textarea, .form-select');
    formInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
    });
    
    // Success message auto-hide
    const successMessage = document.querySelector('.success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            successMessage.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 300);
        }, 5000);
    }
});

// Add ripple animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@endsection