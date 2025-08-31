<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiJAGA - Pengaturan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .page-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            text-align: center;
            border-left: 5px solid #007bff;
        }

        .page-header h1 {
            color: #2c3e50;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .role-badge {
            display: inline-block;
            padding: 8px 20px;
            background: #007bff;
            color: white;
            border-radius: 25px;
            font-size: 0.9em;
            font-weight: 600;
        }

        /* Role Selector */
        .role-selector {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            text-align: center;
        }

        .role-selector h5 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .role-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .role-btn {
            padding: 8px 20px;
            border: 2px solid #007bff;
            background: white;
            color: #007bff;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .role-btn:hover,
        .role-btn.active {
            background: #007bff;
            color: white;
        }

        /* Settings Sections */
        .settings-container {
            display: grid;
            gap: 30px;
            grid-template-columns: 1fr;
        }

        .settings-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .card-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-header i {
            font-size: 1.5em;
            color: #007bff;
        }

        .card-header h5 {
            color: #2c3e50;
            font-weight: 600;
            margin: 0;
        }

        .admin-badge {
            background: #dc3545;
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75em;
            font-weight: 600;
            margin-left: auto;
        }

        .card-body {
            padding: 0;
        }

        /* Setting Items */
        .setting-item {
            padding: 20px;
            border-bottom: 1px solid #f1f3f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background-color 0.3s ease;
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-item:hover {
            background-color: #f8f9fa;
        }

        .setting-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .setting-icon {
            width: 40px;
            height: 40px;
            background: #e9ecef;
            color: #007bff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1em;
        }

        .setting-details h6 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .setting-details p {
            color: #6c757d;
            font-size: 0.9em;
            margin: 0;
        }

        /* Controls */
        .setting-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #545b62;
            color: white;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Toggle Switch */
        .toggle-switch {
            width: 50px;
            height: 25px;
            background: #ccc;
            border-radius: 25px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-switch.active {
            background: #28a745;
        }

        .toggle-switch::before {
            content: '';
            width: 21px;
            height: 21px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .toggle-switch.active::before {
            left: 27px;
        }

        /* Admin Only Section */
        .admin-only {
            border-left: 4px solid #dc3545;
        }

        .admin-only .card-header {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.05), rgba(220, 53, 69, 0.1));
        }

        /* Coming Soon Items */
        .coming-soon {
            opacity: 0.6;
        }

        .coming-soon .setting-item {
            background: #f8f9fa;
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d1e7dd;
            border-color: #badbcc;
            color: #0f5132;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c2c7;
            color: #842029;
        }

        .alert-info {
            background-color: #d1ecf1;
            border-color: #b6d4e3;
            color: #055160;
        }

        .btn-close {
            background: none;
            border: none;
            font-size: 1.2em;
            cursor: pointer;
            margin-left: auto;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .setting-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .setting-controls {
                width: 100%;
                justify-content: flex-end;
            }

            .role-buttons {
                flex-direction: column;
                align-items: center;
            }

            .role-btn {
                width: 200px;
                text-align: center;
            }
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }

        .notification.success {
            background: #28a745;
        }

        .notification.info {
            background: #007bff;
        }

        .notification.error {
            background: #dc3545;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1><i class="fas fa-shield-alt me-2"></i>SiJAGA</h1>
            <p>Sistem Informasi Jadwal Kegiatan - Pengaturan</p>
            <div class="role-badge">
                <i class="fas fa-user-cog me-1"></i>
                <span id="currentRole">Administrator</span>
            </div>
        </div>

        <!-- Success Alert (Example) -->
        <div class="alert alert-success" style="display: none;" id="successAlert">
            <i class="fas fa-check-circle"></i>
            <span>Pengaturan berhasil disimpan!</span>
            <button class="btn-close" onclick="closeAlert('successAlert')">&times;</button>
        </div>

        <!-- Role Selector for Demo -->
        <div class="role-selector">
            <h5><i class="fas fa-exchange-alt me-2"></i>Simulasi Role (untuk demo)</h5>
            <div class="role-buttons">
                <button class="role-btn active" onclick="switchRole('admin')">
                    <i class="fas fa-user-cog me-1"></i> Admin
                </button>
                <button class="role-btn" onclick="switchRole('pimpinan')">
                    <i class="fas fa-user-tie me-1"></i> Pimpinan
                </button>
                <button class="role-btn" onclick="switchRole('petugas')">
                    <i class="fas fa-user me-1"></i> Petugas
                </button>
            </div>
        </div>

        <div class="settings-container">
            <!-- Personal Settings - Semua Role -->
            <div class="settings-card">
                <div class="card-header">
                    <i class="fas fa-user-cog"></i>
                    <h5>Pengaturan Akun</h5>
                </div>
                <div class="card-body">
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-user-edit"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Profil Pengguna</h6>
                                <p>Ubah nama, email, dan foto profil</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-primary" onclick="openModal('profile')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Ubah Password</h6>
                                <p>Ganti password untuk keamanan akun</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-primary" onclick="openModal('password')">
                                <i class="fas fa-lock"></i> Ubah
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-moon"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Mode Tampilan</h6>
                                <p>Pilih tema terang atau gelap</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <div class="toggle-switch" id="darkMode" onclick="toggleDarkMode()"></div>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Notifikasi</h6>
                                <p>Terima notifikasi jadwal dan kegiatan</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <div class="toggle-switch active" id="notifications" onclick="toggleNotifications()"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings - Admin Only -->
            <div class="settings-card admin-only" id="systemSettings">
                <div class="card-header">
                    <i class="fas fa-cogs"></i>
                    <h5>Pengaturan Sistem</h5>
                    <div class="admin-badge">Admin Only</div>
                </div>
                <div class="card-body">
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Manajemen User</h6>
                                <p>Kelola akun petugas dan pimpinan</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-primary" onclick="openModal('users')">
                                <i class="fas fa-users"></i> Kelola
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Pengaturan Aplikasi</h6>
                                <p>Logo, nama sistem, informasi instansi</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-primary" onclick="openModal('app')">
                                <i class="fas fa-edit"></i> Atur
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Backup & Restore</h6>
                                <p>Cadangkan dan pulihkan data sistem</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-secondary" onclick="openModal('backup')">
                                <i class="fas fa-download"></i> Backup
                            </button>
                            <button class="btn btn-primary" onclick="openModal('restore')">
                                <i class="fas fa-upload"></i> Restore
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Pengaturan Laporan</h6>
                                <p>Format dan range default laporan</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-primary" onclick="openModal('reports')">
                                <i class="fas fa-chart-bar"></i> Atur
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Integration Settings - Future Development -->
            <div class="settings-card coming-soon">
                <div class="card-header">
                    <i class="fas fa-plug"></i>
                    <h5>Integrasi (Pengembangan)</h5>
                </div>
                <div class="card-body">
                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Integrasi Absensi</h6>
                                <p>Sinkronisasi dengan sistem absensi</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-code"></i> Coming Soon
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Notifikasi WhatsApp</h6>
                                <p>Kirim notifikasi via WhatsApp</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-code"></i> Coming Soon
                            </button>
                        </div>
                    </div>

                    <div class="setting-item">
                        <div class="setting-info">
                            <div class="setting-icon">
                                <i class="fab fa-google-drive"></i>
                            </div>
                            <div class="setting-details">
                                <h6>Auto Export Cloud</h6>
                                <p>Export otomatis ke Google Drive</p>
                            </div>
                        </div>
                        <div class="setting-controls">
                            <button class="btn btn-secondary" disabled>
                                <i class="fas fa-code"></i> Coming Soon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentUserRole = 'admin';

        function switchRole(role) {
            currentUserRole = role;
            
            // Update role indicator
            const roleNames = {
                'admin': 'Administrator',
                'pimpinan': 'Pimpinan',
                'petugas': 'Petugas'
            };
            document.getElementById('currentRole').textContent = roleNames[role];
            
            // Update active role button
            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Show/hide system settings based on role
            const systemSettings = document.getElementById('systemSettings');
            if (role === 'admin') {
                systemSettings.style.display = 'block';
            } else {
                systemSettings.style.display = 'none';
            }
        }

        function toggleDarkMode() {
            const toggle = document.getElementById('darkMode');
            toggle.classList.toggle('active');
            
            if (toggle.classList.contains('active')) {
                showNotification('Mode gelap diaktifkan', 'success');
            } else {
                showNotification('Mode terang diaktifkan', 'success');
            }
        }

        function toggleNotifications() {
            const toggle = document.getElementById('notifications');
            toggle.classList.toggle('active');
            
            if (toggle.classList.contains('active')) {
                showNotification('Notifikasi diaktifkan', 'success');
            } else {
                showNotification('Notifikasi dinonaktifkan', 'info');
            }
        }

        function openModal(type) {
            const actions = {
                'profile': 'Membuka pengaturan profil...',
                'password': 'Membuka form ubah password...',
                'users': 'Membuka manajemen user...',
                'app': 'Membuka pengaturan aplikasi...',
                'backup': 'Memulai proses backup...',
                'restore': 'Membuka restore data...',
                'reports': 'Membuka pengaturan laporan...'
            };
            
            showNotification(actions[type] || 'Membuka pengaturan...', 'info');
        }

        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        function closeAlert(alertId) {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.style.display = 'none';
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            showNotification('Halaman pengaturan dimuat', 'success');
        });
    </script>
</body>
</html>