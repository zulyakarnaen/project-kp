@extends('layouts.app')

@section('page-title', 'Tambah User Baru')

@section('content')

<!-- Main Form Container -->
<div class="form-container">
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="header-text">
                <h2>Tambah User Baru</h2>
                <p>Tambahkan pengguna baru dengan informasi lengkap ke sistem SIJAGA</p>
            </div>
        </div>
        <div class="header-decoration">
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
            <div class="decoration-dot"></div>
        </div>
    </div>

    <form action="{{ route('manajemen_user.store') }}" method="POST" class="modern-form">
        @csrf
        
        <div class="form-grid">
            <!-- Left Column -->
            <div class="form-column">
                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-2"></i>Nama Lengkap
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="form-input @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               placeholder="Masukkan nama lengkap"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('name')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label for="username" class="form-label">
                        <i class="fas fa-at me-2"></i>Username
                    </label>
                    <div class="input-wrapper">
                        <input type="text" 
                               class="form-input @error('username') is-invalid @enderror" 
                               id="username" 
                               name="username" 
                               value="{{ old('username') }}" 
                               placeholder="Username (opsional - auto generate)">
                        <div class="input-glow"></div>
                    </div>
                    @error('username')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Email
                    </label>
                    <div class="input-wrapper">
                        <input type="email" 
                               class="form-input @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="contoh@email.com"
                               required>
                        <div class="input-glow"></div>
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label for="role" class="form-label">
                        <i class="fas fa-user-tag me-2"></i>Role Pengguna
                    </label>
                    <div class="select-wrapper">
                        <select class="form-select @error('role') is-invalid @enderror" 
                                id="role" 
                                name="role" 
                                required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>Operator</option>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        <div class="select-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="input-glow"></div>
                    </div>
                    @error('role')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div class="form-column">
                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <div class="password-wrapper">
                        <div class="input-wrapper">
                            <input type="password" 
                                   class="form-input @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Minimal 8 karakter"
                                   required>
                            <div class="input-glow"></div>
                        </div>
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-2"></i>Konfirmasi Password
                    </label>
                    <div class="password-wrapper">
                        <div class="input-wrapper">
                            <input type="password" 
                                   class="form-input @error('password_confirmation') is-invalid @enderror" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Ulangi password"
                                   required>
                            <div class="input-glow"></div>
                        </div>
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Status Akun -->
                <div class="form-group">
                    <label for="is_active" class="form-label">
                        <i class="fas fa-toggle-on me-2"></i>Status Akun
                    </label>
                    <div class="select-wrapper">
                        <select class="form-select @error('is_active') is-invalid @enderror" 
                                id="is_active" 
                                name="is_active" 
                                required>
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        <div class="select-arrow">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="input-glow"></div>
                    </div>
                    @error('is_active')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Informasi Role -->
                <div class="form-group">
                    <label for="role_info" class="form-label">
                        <i class="fas fa-info-circle me-2"></i>Informasi Role
                    </label>
                    <div class="textarea-wrapper">
                        <div class="role-description" id="role_description">
                            <div class="role-item">
                                <strong>Administrator:</strong> Akses penuh ke seluruh sistem
                            </div>
                            <div class="role-item">
                                <strong>Pegawai:</strong> Akses untuk melihat data pada sistem
                            </div>
                            <div class="role-item">
                                <strong>Pimpinan:</strong> Akses untuk melihat data pada sistem
                            </div>
                        </div>
                    </div>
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
                <a href="{{ route('manajemen_user.index') }}" class="btn-cancel">
                    <div class="btn-ripple"></div>
                    <i class="fas fa-times me-2"></i>Batal
                </a>
                <button type="submit" class="btn-submit">
                    <div class="btn-shine"></div>
                    <i class="fas fa-save me-2"></i>Simpan User
                </button>
            </div>
        </div>
    </form>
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

/* Password Wrapper */
.password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.password-wrapper .input-wrapper {
    flex: 1;
}

.password-toggle {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: rgba(255,255,255,0.6);
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    transition: all 0.3s ease;
    z-index: 10;
}

.password-toggle:hover {
    color: #4285f4;
    background: rgba(66, 133, 244, 0.1);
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

/* Role Description */
.role-description {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 16px;
    backdrop-filter: blur(5px);
}

.role-item {
    color: rgba(255,255,255,0.8);
    margin-bottom: 8px;
    font-size: 0.9rem;
    line-height: 1.4;
}

.role-item:last-child {
    margin-bottom: 0;
}

.role-item strong {
    color: #4285f4;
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
        0 20px 50px rgba(66, 133, 244, 0.5),
        0 8px 30px rgba(124, 58, 237, 0.4);
}

@keyframes gradientShift {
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
    // Auto-generate username from name
    const nameInput = document.getElementById('name');
    const usernameInput = document.getElementById('username');
    
    if (nameInput && usernameInput) {
        nameInput.addEventListener('input', function() {
            if (usernameInput.value === '') {
                // Generate username from name (lowercase, no spaces/special chars)
                const username = this.value.toLowerCase()
                                          .replace(/\s+/g, '')
                                          .replace(/[^a-z0-9]/g, '')
                                          .substring(0, 20);
                usernameInput.value = username;
            }
        });
    }
    
    // Password confirmation validation
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            if (passwordInput.value !== this.value) {
                this.setCustomValidity('Password tidak sama');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
            }
        });
    }
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            if (confirmPasswordInput.value !== '') {
                confirmPasswordInput.dispatchEvent(new Event('input'));
            }
        });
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
    
    // Role description highlight
    const roleSelect = document.getElementById('role');
    if (roleSelect) {
        roleSelect.addEventListener('change', function() {
            const roleItems = document.querySelectorAll('.role-item');
            roleItems.forEach(item => item.style.opacity = '0.6');
            
            const selectedRole = this.value;
            roleItems.forEach(item => {
                const roleText = item.querySelector('strong').textContent.toLowerCase();
                if (roleText.includes(selectedRole) || selectedRole === '') {
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(5px)';
                    setTimeout(() => {
                        item.style.transform = 'translateX(0)';
                    }, 200);
                }
            });
        });
    }
});

// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = document.querySelector(`button[onclick="togglePassword('${inputId}')"]`);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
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