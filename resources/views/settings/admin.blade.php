<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiJAGA - Admin Settings</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --border-color: #dee2e6;
            --shadow: 0 2px 10px rgba(0,0,0,0.08);
            --border-radius: 10px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header */
        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header h1 {
            color: var(--dark-color);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .page-header p {
            color: var(--secondary-color);
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--danger-color), #ff6b6b);
            color: white;
            border-radius: 50px;
            font-size: 0.9em;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Navigation Tabs */
        .settings-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .nav-tabs {
            border: none;
            background: transparent;
        }

        .nav-link {
            border: none;
            color: var(--secondary-color);
            font-weight: 600;
            padding: 20px 30px;
            transition: var(--transition);
            position: relative;
            background: transparent;
        }

        .nav-link:hover {
            color: var(--primary-color);
            background: rgba(0, 123, 255, 0.05);
        }

        .nav-link.active {
            color: var(--primary-color);
            background: rgba(0, 123, 255, 0.1);
            border-bottom: 3px solid var(--primary-color);
        }

        .nav-link i {
            margin-right: 8px;
            font-size: 1.1em;
        }

        /* Settings Cards */
        .settings-container {
            display: grid;
            gap: 30px;
        }

        .settings-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .settings-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--light-color), #ffffff);
            padding: 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-header i {
            font-size: 1.8em;
            color: var(--primary-color);
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 123, 255, 0.1);
            border-radius: 12px;
        }

        .card-header h5 {
            color: var(--dark-color);
            font-weight: 700;
            margin: 0;
            font-size: 1.3rem;
        }

        .card-body {
            padding: 0;
        }

        /* Setting Items */
        .setting-item {
            padding: 25px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--transition);
            position: relative;
        }

        .setting-item:last-child {
            border-bottom: none;
        }

        .setting-item:hover {
            background: rgba(0, 123, 255, 0.02);
            padding-left: 35px;
        }

        .setting-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary-color);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .setting-item:hover::before {
            transform: scaleY(1);
        }

        .setting-info {
            display: flex;
            align-items: center;
            gap: 20px;
            flex: 1;
        }

        .setting-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), #4dabf7);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
        }

        .setting-details h6 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        .setting-details p {
            color: var(--secondary-color);
            font-size: 0.95em;
            margin: 0;
            line-height: 1.5;
        }

        /* Controls */
        .setting-controls {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 600;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #4dabf7);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #51cf66);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #ff6b6b);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.3);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary-color), #868e96);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
            color: white;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Toggle Switch */
        .toggle-switch {
            width: 60px;
            height: 30px;
            background: var(--secondary-color);
            border-radius: 30px;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.2);
        }

        .toggle-switch.active {
            background: linear-gradient(135deg, var(--success-color), #51cf66);
        }

        .toggle-switch::before {
            content: '';
            width: 26px;
            height: 26px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: var(--transition);
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .toggle-switch.active::before {
            left: 32px;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), #4dabf7);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            padding: 20px 30px;
        }

        .modal-title {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 30px;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 12px 15px;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
        }

        /* Status Indicators */
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .status-active {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-color);
        }

        .status-inactive {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            z-index: 1050;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        }

        .notification.success {
            background: linear-gradient(135deg, var(--success-color), #51cf66);
        }

        .notification.info {
            background: linear-gradient(135deg, var(--info-color), #22b8cf);
        }

        .notification.error {
            background: linear-gradient(135deg, var(--danger-color), #ff6b6b);
        }

        .notification.warning {
            background: linear-gradient(135deg, var(--warning-color), #ffd43b);
            color: var(--dark-color);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* System Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .stat-label {
            color: var(--secondary-color);
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .setting-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .setting-controls {
                width: 100%;
                justify-content: flex-end;
            }

            .nav-link {
                padding: 15px 20px;
                font-size: 0.9rem;
            }

            .page-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1><i class="fas fa-shield-alt me-3"></i>SiJAGA Admin Panel</h1>
            <p>Sistem Informasi Jadwal Kegiatan - Pengaturan Administrator</p>
            <div class="admin-badge">
                <i class="fas fa-crown"></i>
                <span>Super Administrator</span>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number" id="totalUsers">125</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="activeUsers">98</div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalSchedules">342</div>
                <div class="stat-label">Total Schedules</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="systemUptime">99.9%</div>
                <div class="stat-label">System Uptime</div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="settings-nav">
            <ul class="nav nav-tabs" id="settingsTabs">
                <li class="nav-item">
                    <a class="nav-link active" id="system-tab" data-bs-toggle="tab" href="#system">
                        <i class="fas fa-cogs"></i>System Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="users-tab" data-bs-toggle="tab" href="#users">
                        <i class="fas fa-users"></i>User Management
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="security-tab" data-bs-toggle="tab" href="#security">
                        <i class="fas fa-lock"></i>Security
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="backup-tab" data-bs-toggle="tab" href="#backup">
                        <i class="fas fa-database"></i>Backup & Maintenance
                    </a>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content" id="settingsTabContent">
            <!-- System Settings Tab -->
            <div class="tab-pane fade show active" id="system">
                <div class="settings-container">
                    <!-- Application Settings -->
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-building"></i>
                            <h5>Application Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>System Information</h6>
                                        <p>Edit system name, logo, and organization details</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('systemInfo')">
                                        <i class="fas fa-edit"></i> Configure
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Schedule Settings</h6>
                                        <p>Default time slots, working hours, and schedule rules</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('scheduleSettings')">
                                        <i class="fas fa-clock"></i> Configure
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-bell"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Notification Settings</h6>
                                        <p>Configure email, SMS, and push notification settings</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch active" id="notifications" onclick="toggleNotifications()"></div>
                                    <button class="btn btn-secondary" onclick="openModal('notificationSettings')">
                                        <i class="fas fa-cog"></i> Advanced
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Localization</h6>
                                        <p>Language, timezone, date format, and regional settings</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <span class="status-indicator status-active">
                                        <i class="fas fa-check-circle"></i> ID-ID
                                    </span>
                                    <button class="btn btn-primary" onclick="openModal('localization')">
                                        <i class="fas fa-language"></i> Change
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Performance -->
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-tachometer-alt"></i>
                            <h5>System Performance</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-memory"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Cache Management</h6>
                                        <p>Clear system cache to improve performance</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <span class="status-indicator status-active">
                                        <i class="fas fa-check-circle"></i> Healthy
                                    </span>
                                    <button class="btn btn-secondary" onclick="clearCache()">
                                        <i class="fas fa-broom"></i> Clear Cache
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-compress-arrows-alt"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Database Optimization</h6>
                                        <p>Optimize database tables and indexes</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-success" onclick="optimizeDatabase()">
                                        <i class="fas fa-tools"></i> Optimize
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Performance Monitoring</h6>
                                        <p>Enable detailed performance monitoring and logging</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch active" id="monitoring" onclick="toggleMonitoring()"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Management Tab -->
            <div class="tab-pane fade" id="users">
                <div class="settings-container">
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-users-cog"></i>
                            <h5>User Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Add New User</h6>
                                        <p>Create new user accounts for staff and leaders</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-success" onclick="openModal('addUser')">
                                        <i class="fas fa-plus"></i> Add User
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Manage Existing Users</h6>
                                        <p>View, edit, activate, or deactivate user accounts</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('manageUsers')">
                                        <i class="fas fa-list"></i> View All
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Role & Permissions</h6>
                                        <p>Configure user roles and access permissions</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('roles')">
                                        <i class="fas fa-key"></i> Configure
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-file-import"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Bulk Import Users</h6>
                                        <p>Import multiple users from Excel or CSV file</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-secondary" onclick="openModal('bulkImport')">
                                        <i class="fas fa-upload"></i> Import
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div class="tab-pane fade" id="security">
                <div class="settings-container">
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-shield-alt"></i>
                            <h5>Security Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Password Policy</h6>
                                        <p>Configure password requirements and expiration</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('passwordPolicy')">
                                        <i class="fas fa-cog"></i> Configure
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Two-Factor Authentication</h6>
                                        <p>Enable 2FA for enhanced security</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch" id="twoFactor" onclick="toggleTwoFactor()"></div>
                                    <button class="btn btn-secondary" onclick="openModal('twoFactorSetup')">
                                        <i class="fas fa-cog"></i> Setup
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-history"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Login History</h6>
                                        <p>View recent login attempts and security logs</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('loginHistory')">
                                        <i class="fas fa-eye"></i> View Logs
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-ban"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>IP Blocking</h6>
                                        <p>Manage blocked IP addresses and access restrictions</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <span class="status-indicator status-active">
                                        <i class="fas fa-shield-alt"></i> Active
                                    </span>
                                    <button class="btn btn-primary" onclick="openModal('ipBlocking')">
                                        <i class="fas fa-list"></i> Manage
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Security Alerts</h6>
                                        <p>Configure alerts for suspicious activities</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch active" id="securityAlerts" onclick="toggleSecurityAlerts()"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Backup & Maintenance Tab -->
            <div class="tab-pane fade" id="backup">
                <div class="settings-container">
                    <!-- Backup Management -->
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-database"></i>
                            <h5>Backup Management</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Create Backup</h6>
                                        <p>Generate a full system backup including database and files</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-success" onclick="createBackup()">
                                        <i class="fas fa-play"></i> Start Backup
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Automatic Backup</h6>
                                        <p>Schedule automatic daily/weekly backups</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch active" id="autoBackup" onclick="toggleAutoBackup()"></div>
                                    <button class="btn btn-secondary" onclick="openModal('backupSchedule')">
                                        <i class="fas fa-calendar"></i> Schedule
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-upload"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Restore from Backup</h6>
                                        <p>Restore system from a previous backup file</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-danger" onclick="openModal('restoreBackup')">
                                        <i class="fas fa-undo"></i> Restore
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-list"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Backup History</h6>
                                        <p>View and manage existing backup files</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('backupHistory')">
                                        <i class="fas fa-history"></i> View History
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Maintenance -->
                    <div class="settings-card">
                        <div class="card-header">
                            <i class="fas fa-tools"></i>
                            <h5>System Maintenance</h5>
                        </div>
                        <div class="card-body">
                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-broom"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Clean Temporary Files</h6>
                                        <p>Remove temporary files and logs to free up space</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <span class="status-indicator status-pending">
                                        <i class="fas fa-exclamation-triangle"></i> 2.3 GB
                                    </span>
                                    <button class="btn btn-secondary" onclick="cleanTempFiles()">
                                        <i class="fas fa-trash"></i> Clean Now
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-sync-alt"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>System Update</h6>
                                        <p>Check and install system updates</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <span class="status-indicator status-active">
                                        <i class="fas fa-check"></i> Up to date
                                    </span>
                                    <button class="btn btn-primary" onclick="checkUpdates()">
                                        <i class="fas fa-search"></i> Check Updates
                                    </button>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-power-off"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>Maintenance Mode</h6>
                                        <p>Enable maintenance mode to perform system updates</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <div class="toggle-switch" id="maintenanceMode" onclick="toggleMaintenanceMode()"></div>
                                </div>
                            </div>

                            <div class="setting-item">
                                <div class="setting-info">
                                    <div class="setting-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="setting-details">
                                        <h6>System Logs</h6>
                                        <p>View and download system error logs</p>
                                    </div>
                                </div>
                                <div class="setting-controls">
                                    <button class="btn btn-primary" onclick="openModal('systemLogs')">
                                        <i class="fas fa-file-alt"></i> View Logs
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- System Info Modal -->
    <div class="modal fade" id="systemInfoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-building"></i>
                        System Information Settings
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="systemInfoForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="systemName" class="form-label">System Name</label>
                                <input type="text" class="form-control" id="systemName" value="SiJAGA">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="organizationName" class="form-label">Organization Name</label>
                                <input type="text" class="form-control" id="organizationName" value="Government Agency">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="organizationAddress" class="form-label">Organization Address</label>
                            <textarea class="form-control" id="organizationAddress" rows="3">Jl. Sudirman No. 123, Jakarta</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contactPhone" class="form-label">Contact Phone</label>
                                <input type="tel" class="form-control" id="contactPhone" value="+62-21-1234567">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="contactEmail" class="form-label">Contact Email</label>
                                <input type="email" class="form-control" id="contactEmail" value="info@agency.go.id">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="systemLogo" class="form-label">System Logo</label>
                            <input type="file" class="form-control" id="systemLogo" accept="image/*">
                            <small class="form-text text-muted">Recommended size: 200x200px, PNG format</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveSystemInfo()">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus"></i>
                        Add New User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="userName" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="userName" required>
                        </div>
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="userEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="userRole" class="form-label">User Role</label>
                            <select class="form-control" id="userRole" required>
                                <option value="">Select Role</option>
                                <option value="petugas">Petugas</option>
                                <option value="pimpinan">Pimpinan</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="userDepartment" class="form-label">Department</label>
                            <input type="text" class="form-control" id="userDepartment">
                        </div>
                        <div class="mb-3">
                            <label for="userPhone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="userPhone">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="sendWelcomeEmail" checked>
                            <label class="form-check-label" for="sendWelcomeEmail">
                                Send welcome email with login credentials
                            </label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="addUser()">
                        <i class="fas fa-plus"></i> Add User
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let currentSettings = {
            notifications: true,
            monitoring: true,
            autoBackup: true,
            twoFactor: false,
            securityAlerts: true,
            maintenanceMode: false
        };

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            updateStatsCounters();
            showNotification('Admin settings panel loaded successfully', 'success');
            
            // Simulate real-time updates
            setInterval(updateStatsCounters, 30000);
        });

        // Toggle functions
        function toggleNotifications() {
            const toggle = document.getElementById('notifications');
            toggle.classList.toggle('active');
            currentSettings.notifications = toggle.classList.contains('active');
            
            if (currentSettings.notifications) {
                showNotification('System notifications enabled', 'success');
            } else {
                showNotification('System notifications disabled', 'info');
            }
        }

        function toggleMonitoring() {
            const toggle = document.getElementById('monitoring');
            toggle.classList.toggle('active');
            currentSettings.monitoring = toggle.classList.contains('active');
            
            if (currentSettings.monitoring) {
                showNotification('Performance monitoring enabled', 'success');
            } else {
                showNotification('Performance monitoring disabled', 'warning');
            }
        }

        function toggleTwoFactor() {
            const toggle = document.getElementById('twoFactor');
            toggle.classList.toggle('active');
            currentSettings.twoFactor = toggle.classList.contains('active');
            
            if (currentSettings.twoFactor) {
                showNotification('Two-factor authentication enabled', 'success');
            } else {
                showNotification('Two-factor authentication disabled', 'warning');
            }
        }

        function toggleSecurityAlerts() {
            const toggle = document.getElementById('securityAlerts');
            toggle.classList.toggle('active');
            currentSettings.securityAlerts = toggle.classList.contains('active');
            
            if (currentSettings.securityAlerts) {
                showNotification('Security alerts enabled', 'success');
            } else {
                showNotification('Security alerts disabled', 'warning');
            }
        }

        function toggleAutoBackup() {
            const toggle = document.getElementById('autoBackup');
            toggle.classList.toggle('active');
            currentSettings.autoBackup = toggle.classList.contains('active');
            
            if (currentSettings.autoBackup) {
                showNotification('Automatic backup enabled', 'success');
            } else {
                showNotification('Automatic backup disabled', 'warning');
            }
        }

        function toggleMaintenanceMode() {
            const toggle = document.getElementById('maintenanceMode');
            toggle.classList.toggle('active');
            currentSettings.maintenanceMode = toggle.classList.contains('active');
            
            if (currentSettings.maintenanceMode) {
                showNotification('Maintenance mode activated - System is now offline for users', 'error');
            } else {
                showNotification('Maintenance mode deactivated - System is back online', 'success');
            }
        }

        // Modal functions
        function openModal(type) {
            const modals = {
                'systemInfo': 'systemInfoModal',
                'addUser': 'addUserModal',
                'scheduleSettings': null,
                'notificationSettings': null,
                'localization': null,
                'passwordPolicy': null,
                'twoFactorSetup': null,
                'loginHistory': null,
                'ipBlocking': null,
                'manageUsers': null,
                'roles': null,
                'bulkImport': null,
                'backupSchedule': null,
                'restoreBackup': null,
                'backupHistory': null,
                'systemLogs': null
            };
            
            const modalId = modals[type];
            if (modalId) {
                const modal = new bootstrap.Modal(document.getElementById(modalId));
                modal.show();
            } else {
                showNotification(`Opening ${type} configuration...`, 'info');
            }
        }

        // Action functions
        function clearCache() {
            showNotification('Clearing system cache...', 'info');
            
            setTimeout(() => {
                showNotification('System cache cleared successfully', 'success');
            }, 2000);
        }

        function optimizeDatabase() {
            showNotification('Starting database optimization...', 'info');
            
            setTimeout(() => {
                showNotification('Database optimization completed', 'success');
            }, 5000);
        }

        function createBackup() {
            showNotification('Starting system backup...', 'info');
            
            // Simulate backup progress
            let progress = 0;
            const interval = setInterval(() => {
                progress += 10;
                if (progress <= 100) {
                    showNotification(`Backup progress: ${progress}%`, 'info');
                } else {
                    clearInterval(interval);
                    showNotification('System backup completed successfully', 'success');
                }
            }, 1000);
        }

        function cleanTempFiles() {
            showNotification('Cleaning temporary files...', 'info');
            
            setTimeout(() => {
                showNotification('Temporary files cleaned - 2.3 GB freed', 'success');
                document.querySelector('.status-pending').innerHTML = '<i class="fas fa-check"></i> Clean';
                document.querySelector('.status-pending').className = 'status-indicator status-active';
            }, 3000);
        }

        function checkUpdates() {
            showNotification('Checking for system updates...', 'info');
            
            setTimeout(() => {
                showNotification('System is up to date', 'success');
            }, 2000);
        }

        // Form handlers
        function saveSystemInfo() {
            const systemName = document.getElementById('systemName').value;
            const orgName = document.getElementById('organizationName').value;
            
            if (!systemName || !orgName) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }
            
            showNotification('Saving system information...', 'info');
            
            setTimeout(() => {
                showNotification('System information saved successfully', 'success');
                bootstrap.Modal.getInstance(document.getElementById('systemInfoModal')).hide();
            }, 1500);
        }

        function addUser() {
            const userName = document.getElementById('userName').value;
            const userEmail = document.getElementById('userEmail').value;
            const userRole = document.getElementById('userRole').value;
            
            if (!userName || !userEmail || !userRole) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }
            
            showNotification('Creating new user account...', 'info');
            
            setTimeout(() => {
                showNotification(`User ${userName} created successfully`, 'success');
                bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
                document.getElementById('addUserForm').reset();
                
                // Update user count
                const totalUsers = document.getElementById('totalUsers');
                totalUsers.textContent = parseInt(totalUsers.textContent) + 1;
            }, 2000);
        }

        // Statistics updater
        function updateStatsCounters() {
            const stats = [
                { id: 'totalUsers', min: 120, max: 130 },
                { id: 'activeUsers', min: 90, max: 105 },
                { id: 'totalSchedules', min: 340, max: 350 }
            ];
            
            stats.forEach(stat => {
                const element = document.getElementById(stat.id);
                const newValue = Math.floor(Math.random() * (stat.max - stat.min + 1)) + stat.min;
                element.textContent = newValue;
            });
        }

        // Notification system
        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotification = document.querySelector('.notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `<i class="fas fa-${getNotificationIcon(type)}"></i> ${message}`;
            
            document.body.appendChild(notification);
            
            // Remove after 4 seconds
            setTimeout(() => {
                notification.style.animation = 'slideInRight 0.3s ease reverse';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 4000);
        }

        function getNotificationIcon(type) {
            const icons = {
                'success': 'check-circle',
                'info': 'info-circle',
                'warning': 'exclamation-triangle',
                'error': 'times-circle'
            };
            return icons[type] || 'info-circle';
        }

        // Enhanced tab switching with animations
        document.addEventListener('shown.bs.tab', function (e) {
            const activeTab = e.target.getAttribute('href');
            showNotification(`Switched to ${e.target.textContent.trim()} section`, 'info');
        });
    </script>
</body>
</html>