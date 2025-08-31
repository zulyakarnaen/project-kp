@extends('layouts.app')

@section('page-title', 'Edit Kegiatan')

@section('content')

<!-- Main Form Container -->
<div class="form-container">
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div class="header-text">
                <h2>Edit Kegiatan</h2>
                <p>Perbarui data kegiatan dalam sistem SIJAGA</p>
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
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="success-content">
                <h4>Berhasil!</h4>
                <p>{{ session('success') }}</p>
            </div>
            <button class="success-close" onclick="this.parentElement.style.display='none'">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data" class="modern-form">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <!-- Left Column -->
            <div class="form-column">
                {{-- Nama Kegiatan --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tasks me-2"></i>Nama Kegiatan
                        <span class="required-mark">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="nama_kegiatan" 
                               class="form-input @error('nama_kegiatan') is-invalid @enderror" 
                               value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" 
                               placeholder="Masukkan nama kegiatan"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('nama_kegiatan')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-calendar me-2"></i>Tanggal
                        <span class="required-mark">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="date" 
                               name="tanggal" 
                               class="form-input @error('tanggal') is-invalid @enderror" 
                               value="{{ old('tanggal', $kegiatan->tanggal) }}" 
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

                {{-- Waktu --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-clock me-2"></i>Waktu
                        <span class="required-mark">*</span>
                    </label>
                    <div class="time-range-wrapper">
                        <div class="input-wrapper half-width">
                            <input type="time" 
                                   name="waktu_mulai" 
                                   class="form-input @error('waktu_mulai') is-invalid @enderror" 
                                   value="{{ old('waktu_mulai', $kegiatan->waktu_mulai) }}" 
                                   required>
                            <div class="input-glow"></div>
                        </div>
                        <div class="time-separator">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="input-wrapper half-width">
                            <input type="time" 
                                   name="waktu_selesai" 
                                   class="form-input @error('waktu_selesai') is-invalid @enderror" 
                                   value="{{ old('waktu_selesai', $kegiatan->waktu_selesai) }}" 
                                   required>
                            <div class="input-glow"></div>
                        </div>
                    </div>
                    @error('waktu_mulai')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    @error('waktu_selesai')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-column">
                {{-- Tempat --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-map-marker-alt me-2"></i>Tempat
                        <span class="required-mark">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="tempat" 
                               class="form-input @error('tempat') is-invalid @enderror" 
                               value="{{ old('tempat', $kegiatan->tempat) }}" 
                               placeholder="Contoh: Ruang Meeting A, Aula, Lapangan"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('tempat')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Penanggung Jawab --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user me-2"></i>Penanggung Jawab
                        <span class="required-mark">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               name="penanggung_jawab" 
                               class="form-input @error('penanggung_jawab') is-invalid @enderror" 
                               value="{{ old('penanggung_jawab', $kegiatan->penanggung_jawab) }}" 
                               placeholder="Masukkan nama penanggung jawab"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('penanggung_jawab')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Kegiatan Info --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-info-circle me-2"></i>Informasi Kegiatan
                    </label>
                    <div class="jadwal-info-card">
                        <div class="info-item">
                            <span class="info-label">Dibuat pada:</span>
                            <span class="info-value">{{ $kegiatan->created_at ? $kegiatan->created_at->format('d M Y, H:i') : 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Terakhir diperbarui:</span>
                            <span class="info-value">{{ $kegiatan->updated_at ? $kegiatan->updated_at->format('d M Y, H:i') : 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Periode:</span>
                            <span class="info-value">{{ date('d M Y', strtotime($kegiatan->tanggal)) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Width Columns -->
            <div class="form-column-full">
                {{-- Daftar Peserta --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-users me-2"></i>Daftar Peserta
                        <span class="required-mark">*</span>
                    </label>
                    <div class="textarea-wrapper">
                        <textarea name="daftar_partisipan" 
                                  class="form-textarea @error('daftar_partisipan') is-invalid @enderror" 
                                  rows="3" 
                                  placeholder="Tuliskan daftar peserta (pisahkan dengan koma atau baris baru)..."
                                  required>{{ old('daftar_partisipan', $kegiatan->daftar_partisipan) }}</textarea>
                        <div class="input-glow"></div>
                    </div>
                    @error('daftar_partisipan')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-column-full">
                {{-- Keterangan --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-alt me-2"></i>Keterangan
                    </label>
                    <div class="textarea-wrapper">
                        <textarea name="keterangan" 
                                  class="form-textarea @error('keterangan') is-invalid @enderror" 
                                  rows="3" 
                                  placeholder="Tuliskan keterangan tambahan (opsional)...">{{ old('keterangan', $kegiatan->keterangan) }}</textarea>
                        <div class="input-glow"></div>
                    </div>
                    @error('keterangan')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <div class="form-column-full">
                {{-- Upload Foto --}}
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-camera me-2"></i>Foto Kegiatan
                    </label>
                    <div class="photo-upload-container">
                        <input type="file" 
                            name="foto_kegiatan" 
                            id="foto_kegiatan" 
                            class="form-control @error('foto_kegiatan') is-invalid @enderror" 
                            accept="image/*" 
                            onchange="previewImage(this)">
                        
                        <!-- Preview Area -->
                        <div id="photo-preview" class="photo-preview" style="display: none;">
                            <div class="preview-header">
                                <span class="preview-title"><i class="fas fa-eye me-2"></i>Preview Foto</span>
                                <button type="button" class="btn-remove-photo" onclick="removePhoto()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <img id="preview-image" src="" alt="Preview" class="preview-img">
                        </div>
                        
                        <!-- Upload Instructions -->
                        <div class="upload-instructions">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p class="upload-title"><strong>Klik untuk memilih foto</strong></p>
                            <p class="upload-subtitle">
                                Format yang didukung: JPG, PNG, GIF (Max: 2MB)
                            </p>
                        </div>
                    </div>
                    @error('foto_kegiatan')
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
                    <span>Pastikan semua perubahan sudah benar sebelum menyimpan</span>
                </div>
            </div>
            <div class="actions-right">
                <a href="{{ route('kegiatan.index') }}" class="btn-cancel">
                    <div class="btn-ripple"></div>
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <button type="submit" class="btn-submit">
                    <div class="btn-shine"></div>
                    <i class="fas fa-save me-2"></i>Update Kegiatan
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Tips Section --}}
<div class="tips-container">
    <div class="tips-header">
        <div class="tips-icon">
            <i class="fas fa-lightbulb"></i>
        </div>
        <div class="tips-text">
            <h3>Tips & Panduan</h3>
            <p>Panduan lengkap untuk mengubah data kegiatan</p>
        </div>
    </div>
    <div class="tips-grid">
        <div class="tip-card">
            <div class="tip-icon">📋</div>
            <div class="tip-content">
                <h4>Nama Kegiatan</h4>
                <p>Gunakan nama yang jelas dan deskriptif untuk kegiatan</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">📅</div>
            <div class="tip-content">
                <h4>Tanggal</h4>
                <p>Pastikan tanggal sesuai dengan jadwal yang telah direncanakan</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">⏰</div>
            <div class="tip-content">
                <h4>Waktu</h4>
                <p>Tentukan jam mulai dan selesai dengan tepat untuk estimasi durasi</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">📍</div>
            <div class="tip-content">
                <h4>Tempat</h4>
                <p>Cantumkan lokasi lengkap agar mudah ditemukan peserta</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">👤</div>
            <div class="tip-content">
                <h4>Penanggung Jawab</h4>
                <p>Nama koordinator utama yang dapat dihubungi</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">👥</div>
            <div class="tip-content">
                <h4>Daftar Peserta</h4>
                <p>Sebutkan nama peserta atau estimasi jumlah yang akan hadir</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">📝</div>
            <div class="tip-content">
                <h4>Keterangan</h4>
                <p>Tambahkan informasi penting seperti perlengkapan yang dibutuhkan</p>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon">📸</div>
            <div class="tip-content">
                <h4>Foto Kegiatan</h4>
                <p>Upload gambar untuk dokumentasi dan referensi visual</p>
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
    background: linear-gradient(90deg, #10b981, #3b82f6, #8b5cf6);
    animation: headerGlow 3s ease-in-out infinite;
}

@keyframes headerGlow {
    0%, 100% { opacity: 0.8; }
    50% { opacity: 1; }
}

/* Form Header */
.form-header {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(59, 130, 246, 0.15));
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
    background: linear-gradient(135deg, #10b981, #3b82f6);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    animation: pulse 2s infinite;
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
    margin: 2rem 2.5rem 0;
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(34, 197, 94, 0.15));
    border: 1px solid rgba(16, 185, 129, 0.3);
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    backdrop-filter: blur(10px);
}

.success-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #10b981, #22c55e);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.success-content h4 {
    color: #10b981;
    margin: 0;
    font-size: 1.1rem;
    font-weight: 700;
}

.success-content p {
    color: rgba(255,255,255,0.9);
    margin: 0.25rem 0 0 0;
    font-size: 0.9rem;
}

.success-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    color: rgba(255,255,255,0.6);
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.success-close:hover {
    color: #10b981;
    background: rgba(16, 185, 129, 0.1);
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

.form-column-full {
    grid-column: 1 / -1;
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
    color: #10b981;
}

.required-mark {
    color: #ef4444;
    margin-left: 0.25rem;
}

/* Input Styles */
.input-wrapper, .textarea-wrapper {
    position: relative;
    width: 100%;
}

.form-input, .form-textarea {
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

.form-textarea {
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
}

.form-input:focus, .form-textarea:focus {
    outline: none;
    border-color: #10b981;
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 
        0 0 0 4px rgba(16, 185, 129, 0.2),
        0 8px 25px rgba(16, 185, 129, 0.15);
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
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(59, 130, 246, 0.1));
    border-radius: 16px;
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 1;
}

.input-wrapper:focus-within .input-glow,
.textarea-wrapper:focus-within .input-glow {
    opacity: 1;
}

/* Time Range Styles */
.time-range-wrapper {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.half-width {
    flex: 1;
}

.time-separator {
    color: #10b981;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 24px;
}

/* Photo Upload Styles */
.photo-upload-container {
    position: relative;
    border: 2px dashed rgba(255,255,255,0.3);
    border-radius: 16px;
    padding: 2rem;
    background: rgba(255, 255, 255, 0.05);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    text-align: center;
    backdrop-filter: blur(10px);
    cursor: pointer;
}

.photo-upload-container:hover {
    border-color: #10b981;
    background: rgba(16, 185, 129, 0.05);
    transform: translateY(-2px);
}

.photo-upload-container input[type="file"] {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.upload-instructions {
    pointer-events: none;
    color: rgba(255,255,255,0.7);
}

.upload-instructions i {
    font-size: 3rem;
    color: #10b981;
    margin-bottom: 1rem;
    display: block;
}

.upload-title {
    color: white;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.upload-subtitle {
    color: rgba(255,255,255,0.6);
    font-size: 0.9rem;
    margin: 0;
}

.photo-preview {
    position: relative;
    margin-top: 1rem;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 12px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
}

.preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.preview-title {
    color: rgba(255,255,255,0.9);
    font-weight: 600;
    font-size: 0.9rem;
}

.btn-remove-photo {
    background: #ef4444;
    border: none;
    color: white;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-remove-photo:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.preview-img {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    display: block;
}

/* Jadwal Info Card */
.jadwal-info-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 16px;
    backdrop-filter: blur(5px);
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.info-item:last-child {
    margin-bottom: 0;
    border-bottom: none;
}

.info-label {
    color: rgba(255,255,255,0.7);
    font-size: 0.85rem;
    font-weight: 500;
}

.info-value {
    color: rgba(255,255,255,0.9);
    font-size: 0.85rem;
    font-weight: 600;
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

.form-input.is-invalid, .form-textarea.is-invalid {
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
    color: #10b981;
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
    background: linear-gradient(135deg, #10b981 0%, #3b82f6 50%, #8b5cf6 100%);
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
        0 10px 30px rgba(16, 185, 129, 0.4),
        0 4px 15px rgba(59, 130, 246, 0.3);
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

.btn-submit:hover .btn-shine {
    left: 100%;
}

.btn-submit:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 20px 50px rgba(16, 185, 129, 0.5),
        0 8px 30px rgba(59, 130, 246, 0.4);
}

@keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

/* Tips Container */
.tips-container {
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

.tips-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #f59e0b, #ef4444, #8b5cf6);
    animation: headerGlow 3s ease-in-out infinite;
}

.tips-header {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(139, 92, 246, 0.15));
    padding: 2rem 2.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.tips-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #f59e0b, #8b5cf6);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
}

.tips-text h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    margin: 0;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.tips-text p {
    color: rgba(255,255,255,0.8);
    margin: 0.25rem 0 0 0;
    font-size: 0.9rem;
}

.tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    padding: 2.5rem;
}

.tip-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 16px;
    padding: 1.5rem;
    display: flex;
    gap: 1rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.tip-card:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(245, 158, 11, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.15);
}

.tip-icon {
    font-size: 2rem;
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(139, 92, 246, 0.2));
    border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.tip-content h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
    margin: 0 0 0.5rem 0;
}

.tip-content p {
    color: rgba(255,255,255,0.8);
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.5;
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
    
    .success-message {
        margin: 2rem 1.5rem 0;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .tips-header {
        padding: 1.5rem 2rem;
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .tips-grid {
        grid-template-columns: 1fr;
        padding: 2rem;
        gap: 1rem;
    }
    
    .info-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .time-range-wrapper {
        flex-direction: column;
        gap: 1rem;
    }
    
    .time-separator {
        transform: rotate(90deg);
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
    
    .tips-header {
        padding: 1.5rem;
    }
    
    .tips-grid {
        padding: 1.5rem;
    }
    
    .tip-card {
        padding: 1rem;
        flex-direction: column;
        text-align: center;
    }
    
    .tip-icon {
        align-self: center;
    }
    
    .photo-upload-container {
        padding: 1.5rem;
    }
    
    .upload-instructions i {
        font-size: 2rem;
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

/* Ripple effect keyframes */
@keyframes ripple {
    0% {
        transform: scale(0);
        opacity: 1;
    }
    100% {
        transform: scale(4);
        opacity: 0;
    }
}

/* File input focus states */
.photo-upload-container.drag-over {
    border-color: #10b981;
    background: rgba(16, 185, 129, 0.1);
    transform: scale(1.02);
}

.form-control.is-invalid ~ .upload-instructions {
    color: #ef4444;
}

.form-control.is-invalid ~ .upload-instructions i {
    color: #ef4444;
}
</style>

<script>
function previewImage(input) {
    const file = input.files[0];
    const preview = document.getElementById('photo-preview');
    const previewImg = document.getElementById('preview-image');
    const uploadInstructions = document.querySelector('.upload-instructions');
    
    if (file) {
        // Validasi ukuran file (2MB)
        const maxSize = 2 * 1024 * 1024; // 2MB in bytes
        if (file.size > maxSize) {
            alert('Ukuran file terlalu besar! Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Format file tidak didukung! Gunakan JPG, PNG, atau GIF.');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
            uploadInstructions.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

function removePhoto() {
    const input = document.getElementById('foto_kegiatan');
    const preview = document.getElementById('photo-preview');
    const previewImg = document.getElementById('preview-image');
    const uploadInstructions = document.querySelector('.upload-instructions');
    
    input.value = '';
    previewImg.src = '';
    preview.style.display = 'none';
    uploadInstructions.style.display = 'block';
}

document.addEventListener('DOMContentLoaded', function() {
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
    
    // Auto-hide success message after 5 seconds
    const successMessage = document.querySelector('.success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.opacity = '0';
            successMessage.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                successMessage.style.display = 'none';
            }, 300);
        }, 5000);
    }
    
    // Time validation
    const timeStart = document.querySelector('input[name="waktu_mulai"]');
    const timeEnd = document.querySelector('input[name="waktu_selesai"]');
    
    if (timeStart && timeEnd) {
        function validateTimeRange() {
            const startTime = timeStart.value;
            const endTime = timeEnd.value;
            
            if (startTime && endTime) {
                const start = new Date(`2000-01-01 ${startTime}`);
                const end = new Date(`2000-01-01 ${endTime}`);
                
                // Visual feedback
                if (start >= end) {
                    timeStart.style.borderColor = '#ef4444';
                    timeEnd.style.borderColor = '#ef4444';
                } else {
                    timeStart.style.borderColor = '';
                    timeEnd.style.borderColor = '';
                }
            }
        }
        
        timeStart.addEventListener('change', validateTimeRange);
        timeEnd.addEventListener('change', validateTimeRange);
    }
    
    // Enhanced tip card interactions
    const tipCards = document.querySelectorAll('.tip-card');
    tipCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.02)';
            this.style.boxShadow = '0 15px 35px rgba(245, 158, 11, 0.2)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
    
    // Form field focus animations
    const formInputs = document.querySelectorAll('.form-input, .form-textarea');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            const wrapper = this.closest('.input-wrapper, .textarea-wrapper');
            if (wrapper) {
                wrapper.style.transform = 'scale(1.01)';
            }
        });
        
        input.addEventListener('blur', function() {
            const wrapper = this.closest('.input-wrapper, .textarea-wrapper');
            if (wrapper) {
                wrapper.style.transform = '';
            }
        });
    });
    
    // Drag and drop functionality
    const uploadContainer = document.querySelector('.photo-upload-container');
    const fileInput = document.getElementById('foto_kegiatan');
    
    if (uploadContainer && fileInput) {
        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadContainer.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });
        
        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            uploadContainer.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            uploadContainer.addEventListener(eventName, unhighlight, false);
        });
        
        // Handle dropped files
        uploadContainer.addEventListener('drop', handleDrop, false);
    }
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    function highlight(e) {
        uploadContainer.classList.add('drag-over');
    }
    
    function unhighlight(e) {
        uploadContainer.classList.remove('drag-over');
    }
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            fileInput.files = files;
            previewImage(fileInput);
        }
    }
});
</script>

@endsection