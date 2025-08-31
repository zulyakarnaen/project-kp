{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiJAGA - Sistem Informasi Jadwal & Kegiatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(#d9decb, #003399, #021859);
            min-height: 100vh;
            margin: 0;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            margin: 20px;
            padding: 30px 20px;
            min-height: calc(100vh - 40px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar h2 {
            color: white;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .sidebar .subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .sidebar .menu-section {
            margin-bottom: 30px;
        }
        
        .sidebar .menu-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: none;
            background: none;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        
        .main-content {
            padding: 20px;
        }
        
        .header {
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
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .dashboard-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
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
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: white;
        }
        
        .logout-btn {
            background: rgba(220, 53, 69, 0.8);
            border: none;
            color: white;
            padding: 12px 15px;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(220, 53, 69, 1);
            transform: translateY(-2px);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 10px;
            flex: 1;
            min-height: 100vh;
            padding: 20px;
        }

        .top-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .top-header h1 {
            font-size: 24px;
            color: white;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            color: white;
            font-size: 14px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-left: 10px;
        }

        .content-area {
            padding: 0;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }

        .info-card h2 {
            font-size: 32px;
            color: white;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .info-card p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            margin: 0;
        }

        /* Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .table-container .table {
            margin: 0;
            color: white;
        }

        .table thead th {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.9);
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.4);
            color: white;
        }

        /* Search Box */
        .search-container {
            margin-bottom: 25px;
        }

        .search-container .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            color: white;
        }

        .search-container .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-container .form-control:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.4);
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 250px;
                transform: translateX(-270px);
                transition: transform 0.3s ease;
                margin: 10px;
                min-height: calc(100vh - 20px);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
            
            .content-area {
                padding: 0;
            }
        }

         .table-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .table-header {
            background: rgba(255, 255, 255, 0.15);
            padding: 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-header h3 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }

        .table-header p {
            color: rgba(255, 255, 255, 0.8);
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .modern-table {
            width: 100%;
            margin: 0;
            background: transparent;
        }

        .modern-table thead th {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 18px 20px;
            border: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .modern-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .modern-table tbody td {
            padding: 20px;
            vertical-align: middle;
            border: none;
            color: rgba(255, 255, 255, 0.9);
            text-align: center;
        }

        .table-number {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin: 0 auto;
        }

        .date-info {
            text-align: center;
        }

        .date-day {
            font-size: 16px;
            font-weight: 600;
            color: white;
            margin-bottom: 2px;
        }

        .date-text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        .time-badge {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            border: none;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }

        .shift-badge {
            padding: 6px 14px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .shift-pagi {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: #0d4f3c;
        }

        .shift-siang {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #8b4513;
        }

        .shift-malam {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .divisi-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 16px;
            border-radius: 15px;
            font-weight: 500;
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .petugas-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .petugas-avatar {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .petugas-name {
            color: white;
            font-weight: 500;
        }

        .kegiatan-text {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 15px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 13px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #8b4513;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(252, 182, 159, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            color: #8b1538;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 154, 158, 0.4);
        }

        .table-footer {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-info {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .last-update {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255, 255, 255, 0.6);
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h4 {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
        }

        .empty-state p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .modern-table {
                font-size: 12px;
            }
            
            .modern-table thead th,
            .modern-table tbody td {
                padding: 12px 8px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 4px;
            }
            
            .btn-action {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }

            .petugas-info {
                flex-direction: column;
                gap: 5px;
            }

            .petugas-name {
                font-size: 11px;
            }
        }

            /* Alert Styles */
            .alert {
                border-radius: 15px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 15px 20px;
                backdrop-filter: blur(10px);
            }

            .alert-success {
                background: rgba(72, 187, 120, 0.2);
                color: #48bb78;
                border-color: rgba(72, 187, 120, 0.3);
            }

            .alert-danger {
                background: rgba(245, 101, 101, 0.2);
                color: #f56565;
                border-color: rgba(245, 101, 101, 0.3);
            }

            /* Tambah Jadwal */
            /* Form Container */
            .form-container {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(20px);
                border-radius: 20px;
                padding: 0;
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
                overflow: hidden;
                margin-bottom: 30px;
            }

            .form-header {
                background: rgba(255, 255, 255, 0.15);
                padding: 25px 30px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .form-header h3 {
                color: white;
                margin: 0;
                font-weight: 600;
                font-size: 24px;
            }

            .form-header p {
                color: rgba(255, 255, 255, 0.8);
                margin: 5px 0 0 0;
                font-size: 14px;
            }

            .form-body {
                padding: 40px;
            }

            /* Form Groups */
            .form-group {
                margin-bottom: 25px;
            }

            .form-label {
                color: white;
                font-weight: 600;
                font-size: 14px;
                margin-bottom: 8px;
                display: block;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-label i {
                margin-right: 8px;
                width: 16px;
                color: rgba(255, 255, 255, 0.8);
            }

            /* Form Controls */
            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                padding: 15px 18px;
                color: white;
                font-size: 15px;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
            }

            .form-control::placeholder {
                color: rgba(255, 255, 255, 0.6);
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.15);
                border-color: rgba(255, 255, 255, 0.4);
                box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
                color: white;
                outline: none;
            }

            .form-control:valid {
                border-color: rgba(72, 187, 120, 0.6);
            }

            /* Select Styling */
            .form-select {
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                padding: 15px 18px;
                color: white;
                font-size: 15px;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
                cursor: pointer;
            }

            .form-select:focus {
                background: rgba(255, 255, 255, 0.15);
                border-color: rgba(255, 255, 255, 0.4);
                box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
                color: white;
                outline: none;
            }

            .form-select option {
                background: #003399;
                color: white;
                padding: 10px;
            }

            /* Textarea */
            .form-textarea {
                background: rgba(255, 255, 255, 0.1);
                border: 2px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                padding: 15px 18px;
                color: white;
                font-size: 15px;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
                resize: vertical;
                min-height: 120px;
            }

            .form-textarea:focus {
                background: rgba(255, 255, 255, 0.15);
                border-color: rgba(255, 255, 255, 0.4);
                box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
                color: white;
                outline: none;
            }

            /* Input Icons */
            .input-group {
                position: relative;
            }

            .input-icon {
                position: absolute;
                left: 18px;
                top: 50%;
                transform: translateY(-50%);
                color: rgba(255, 255, 255, 0.6);
                font-size: 16px;
                z-index: 2;
            }

            .input-group .form-control,
            .input-group .form-select {
                padding-left: 50px;
            }

            /* Button Styling */
            .btn-modern {
                padding: 15px 30px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 15px;
                border: none;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                min-width: 140px;
            }

            .btn-success-modern {
                background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
                color: #0d4f3c;
                box-shadow: 0 4px 15px rgba(67, 233, 123, 0.3);
            }

            .btn-success-modern:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(67, 233, 123, 0.4);
                color: #0d4f3c;
            }

            .btn-secondary-modern {
                background: rgba(255, 255, 255, 0.1);
                color: white;
                border: 2px solid rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(10px);
            }

            .btn-secondary-modern:hover {
                background: rgba(255, 255, 255, 0.2);
                border-color: rgba(255, 255, 255, 0.4);
                transform: translateY(-2px);
                color: white;
            }

            /* Button Group */
            .button-group {
                display: flex;
                gap: 15px;
                justify-content: flex-start;
                margin-top: 30px;
                padding-top: 25px;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            /* Form Grid */
            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 25px;
            }

            .form-grid-full {
                grid-column: 1 / -1;
            }

            /* Error Messages */
            .error-message {
                color: #ff6b6b;
                font-size: 12px;
                margin-top: 5px;
                display: block;
                background: rgba(255, 107, 107, 0.1);
                padding: 8px 12px;
                border-radius: 8px;
                border-left: 3px solid #ff6b6b;
            }

            /* Success Messages */
            .success-message {
                background: rgba(72, 187, 120, 0.2);
                color: #48bb78;
                padding: 15px 20px;
                border-radius: 12px;
                border: 1px solid rgba(72, 187, 120, 0.3);
                margin-bottom: 25px;
                backdrop-filter: blur(10px);
            }

            /* Required Indicator */
            .required {
                color: #ff6b6b;
                margin-left: 3px;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .form-body {
                    padding: 25px;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }

                .button-group {
                    flex-direction: column;
                    gap: 10px;
                }

                .btn-modern {
                    width: 100%;
                    min-width: auto;
                }
            }

            /* Animation */
            .form-container {
                animation: slideInUp 0.5s ease-out;
            }

            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
    </style>
</head>
<body>
    <div class="app-container">
         <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <h2>SiJAGA</h2>
                    <p class="subtitle">Sistem Informasi Jadwal<br>& Kegiatan</p>
                    
                    <div class="menu-section">
            <div class="menu-title">Menu</div>
            
            @php
                $user = Auth::user();
            @endphp

            @if($user->role == 'admin')
                <a href="{{ route('dashboard.admin') }}" 
                class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    Dashboard
                </a>
            @elseif($user->role == 'pegawai')
                <a href="{{ route('dashboard.pegawai') }}" 
                class="nav-link {{ request()->routeIs('dashboard.pegawai') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    Dashboard
                </a>
            @elseif($user->role == 'pimpinan')
                <a href="{{ route('dashboard.pimpinan') }}" 
                class="nav-link {{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    Dashboard
                </a>
            @endif

            
            <a href="{{ route('jadwal.index') }}" 
               class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                Jadwal
            </a>
            
            <a href="{{ route('kegiatan.index') }}" 
               class="nav-link {{ request()->routeIs('kegiatan.*') ? 'active' : '' }}">
                <i class="fas fa-tasks"></i>
                Kegiatan
            </a>
            
            <a href="{{ route('menu-harian.index') }}" 
               class="nav-link {{ request()->routeIs('menu-harian.*') ? 'active' : '' }}">
                <i class="fas fa-utensils"></i>
                Menu Harian
            </a>
            
            @auth
                @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                    <a href="{{ route('laporan.index') }}" 
                    class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        Laporan
                    </a>
                @endif
            @endauth
        </div>
        
        <div class="menu-section">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-header">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <div class="user-info">
                    Halo {{ Auth::user()->role === 'admin' ? 'Admin' : 'User' }}!
                    <div class="user-avatar">
                        @if(Auth::user()->name)
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                </div>
            </div>

            <div class="content-area">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>