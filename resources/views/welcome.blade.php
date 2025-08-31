<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - SiJAGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg,#fffee6,#999500,#fffb66,#002776,#0041c4 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            font-family: 'Montserrat', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .welcome-container {
            text-align: center;
            color: white;
            max-width: 600px;
            padding: 40px;
        }

        .welcome-title {
            font-family: 'Pacifico', cursive;
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .app-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 72px;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: 8px;
        }

        .app-subtitle {
            font-family: 'Montserrat', sans-serif;
            font-size: 18px;
            font-weight: 300;
            margin-bottom: 40px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .button-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-bottom: 20px;
        }

        .welcome-btn {
            background-color: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 16px;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .welcome-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .instruction-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 400;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .app-title {
                font-size: 48px;
                letter-spacing: 4px;
            }
            
            .welcome-title {
                font-size: 36px;
            }
            
            .button-container {
                flex-direction: column;
                align-items: center;
            }
            
            .welcome-btn {
                width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1 class="welcome-title">Welcome</h1>
        <h2 class="app-title">SiJAGA</h2>
        <p class="app-subtitle">Sistem Informasi Jadwal & Kegiatan</p>
        
        <div class="button-container">
            <a href="{{ route('register') }}" class="welcome-btn">Daftar</a>
            <a href="{{ route('login') }}" class="welcome-btn">Masuk</a>
        </div>
        
        <p class="instruction-text">Silahkan pilih untuk melanjutkan</p>
    </div>
</body>
</html>