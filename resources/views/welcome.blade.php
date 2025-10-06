<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMG Telkomsel - Sistem Manajemen Gudang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset dan variabel CSS */
        :root {
            --primary-color: #e4002b;
            --primary-dark: #b10c23;
            --primary-light: #ff5c84;
            --secondary-color: #ffd200;
            --text-dark: #333;
            --text-light: #f1f1f1;
            --bg-light: rgba(255, 255, 255, 0.95);
            --bg-dark: rgba(20, 20, 30, 0.95);
            --card-light: rgba(255, 255, 255, 0.8);
            --card-dark: rgba(30, 30, 40, 0.8);
            --transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.12);
            --border-radius: 16px;
        }
        
        * { 
            margin:0; 
            padding:0; 
            box-sizing:border-box; 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; 
        }
        
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            background-size: cover; 
            background-position: center; 
            background-attachment: fixed; 
            color: var(--text-dark); 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            position: relative; 
            overflow-x: hidden; 
            transition: var(--transition);
            line-height: 1.6;
        }
        
        /* Mode gelap */
        .dark-mode { 
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: var(--text-light); 
        }
        
        /* Container utama */
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 20px; 
            position: relative; 
            z-index: 1; 
        }
        
        /* Header */
        header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 25px 30px; 
            margin-bottom: 40px; 
            animation: fadeInDown 0.8s ease-out; 
            backdrop-filter: blur(15px);
            background: var(--card-light);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            z-index: 2;
        }
        
        .dark-mode header {
            background: var(--card-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        @keyframes fadeInDown { 
            0% { opacity: 0; transform: translateY(-30px); } 
            100% { opacity: 1; transform: translateY(0); } 
        }
        
        .logo-container { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
        }
        
        .logo { 
            width: 70px; 
            height: 70px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden; 
            animation: pulse 3s infinite; 
            background: white;
            border-radius: 18px;
            padding: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .logo:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        @keyframes pulse { 
            0% { transform: scale(1); } 
            50% { transform: scale(1.03); } 
            100% { transform: scale(1); } 
        }
        
        .logo img { 
            width: 100%; 
            height: 100%; 
            object-fit: contain; 
        }
        
        .logo-text { 
            font-size: 28px; 
            font-weight: 700; 
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            text-shadow: 0 2px 10px rgba(228, 0, 43, 0.2);
            letter-spacing: -0.5px;
            transition: var(--transition);
        }
        
        .dark-mode .logo-text { 
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-color) 70%, var(--secondary-color) 100%); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            text-shadow: 0 2px 15px rgba(228, 0, 43, 0.4);
        }
        
        nav { 
            display: flex; 
            gap: 15px; 
        }
        
        .nav-btn { 
            padding: 12px 24px; 
            border-radius: 30px; 
            text-decoration: none; 
            font-weight: 600; 
            transition: var(--transition); 
            position: relative; 
            overflow: hidden; 
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }
        
        .nav-btn::before { 
            content: ''; 
            position: absolute; 
            top: 0; 
            left: -100%; 
            width: 100%; 
            height: 100%; 
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); 
            transition: left 0.6s; 
        }
        
        .nav-btn:hover::before { 
            left: 100%; 
        }
        
        .login-btn { 
            background: transparent; 
            border: 2px solid var(--primary-color); 
            color: var(--primary-color); 
        }
        
        .login-btn:hover { 
            background: var(--primary-color); 
            color: white; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(228, 0, 43, 0.25); 
        }
        
        .dashboard-btn { 
            background: #333; 
            color: white; 
            border: 2px solid #333; 
        }
        
        .dashboard-btn:hover { 
            background: #555; 
            border-color: #555; 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); 
        }
        
        .dark-mode .dashboard-btn { 
            background: #444; 
            border-color: #444; 
        }
        
        .dark-mode .dashboard-btn:hover { 
            background: #666; 
            border-color: #666; 
        }
        
        /* Konten utama */
        .main-content { 
            display: flex; 
            gap: 50px; 
            align-items: center; 
            animation: fadeInUp 0.8s ease-out 0.3s both; 
            margin-bottom: 60px;
        }
        
        @keyframes fadeInUp { 
            0% { opacity: 0; transform: translateY(30px); } 
            100% { opacity: 1; transform: translateY(0); } 
        }
        
        .text-content { 
            flex: 1; 
        }
        
        .image-content { 
            flex: 1; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            position: relative; 
        }
        
        h1 { 
            font-size: 3.2rem; 
            margin-bottom: 20px; 
            line-height: 1.2; 
            animation: slideInLeft 0.8s ease-out 0.5s both; 
            font-weight: 800;
            letter-spacing: -1px;
        }
        
        @keyframes slideInLeft { 
            0% { opacity: 0; transform: translateX(-40px); } 
            100% { opacity: 1; transform: translateX(0); } 
        }
        
        .highlight { 
            color: var(--primary-color); 
            position: relative; 
            display: inline-block; 
        }
        
        .highlight::after { 
            content: ''; 
            position: absolute; 
            bottom: 5px; 
            left: 0; 
            width: 100%; 
            height: 6px; 
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); 
            opacity: 0.3;
            border-radius: 3px;
            z-index: -1;
        }
        
        .description { 
            font-size: 1.25rem; 
            line-height: 1.7; 
            margin-bottom: 30px; 
            color: #666; 
            animation: slideInRight 0.8s ease-out 0.7s both; 
            font-weight: 400;
            max-width: 90%;
        }
        
        @keyframes slideInRight { 
            0% { opacity: 0; transform: translateX(40px); } 
            100% { opacity: 1; transform: translateX(0); } 
        }
        
        .dark-mode .description { 
            color: #ccc; 
        }
        
        /* Fitur - Tanpa kotak putih */
        .features { 
            display: flex; 
            flex-direction: column; 
            gap: 20px; 
            margin-bottom: 30px; 
            animation: fadeIn 0.8s ease-out 0.9s both; 
        }
        
        @keyframes fadeIn { 
            0% { opacity: 0; } 
            100% { opacity: 1; } 
        }
        
        .feature { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            transition: var(--transition); 
            padding: 10px 0;
            position: relative;
            overflow: hidden;
        }
        
        .feature::before {
            content: '';
            position: absolute;
            left: -100%;
            top: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(228, 0, 43, 0.05), transparent);
            transition: left 0.6s ease;
        }
        
        .feature:hover::before {
            left: 100%;
        }
        
        .feature:hover { 
            transform: translateX(10px); 
        }
        
        .feature i { 
            color: var(--primary-color); 
            font-size: 1.8rem; 
            transition: var(--transition); 
            background: rgba(228, 0, 43, 0.1);
            padding: 12px;
            border-radius: 12px;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .feature i::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        
        .feature:hover i::after {
            left: 100%;
        }
        
        .feature:hover i { 
            transform: scale(1.1) rotate(5deg); 
            background: rgba(228, 0, 43, 0.15);
            box-shadow: 0 5px 15px rgba(228, 0, 43, 0.2);
        }
        
        .feature-text { 
            font-size: 1.2rem; 
            font-weight: 500;
            position: relative;
            padding-left: 10px;
        }
        
        .feature-text::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: var(--primary-color);
            transition: height 0.3s ease;
        }
        
        .feature:hover .feature-text::before {
            height: 80%;
        }
        
        /* Tombol CTA */
        .cta-buttons { 
            display: flex; 
            gap: 15px; 
            margin-top: 30px; 
            animation: fadeIn 0.8s ease-out 1.1s both; 
        }
        
        .cta-btn { 
            padding: 16px 32px; 
            border-radius: 30px; 
            text-decoration: none; 
            font-weight: 600; 
            transition: var(--transition); 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            position: relative; 
            overflow: hidden; 
            font-size: 1rem;
            letter-spacing: 0.5px;
        }
        
        .cta-btn::after { 
            content: ''; 
            position: absolute; 
            top: 50%; 
            left: 50%; 
            width: 0; 
            height: 0; 
            background: rgba(255,255,255,0.2); 
            border-radius: 50%; 
            transition: width 0.4s, height 0.4s, top 0.4s, left 0.4s; 
        }
        
        .cta-btn:hover::after { 
            width: 300px; 
            height: 300px; 
            top: -50px; 
            left: -50px; 
        }
        
        .primary-btn { 
            background: var(--primary-color); 
            color: white; 
            box-shadow: var(--shadow);
        }
        
        .primary-btn:hover { 
            background: var(--primary-dark); 
            transform: translateY(-3px); 
            box-shadow: var(--shadow-hover); 
        }
        
        .secondary-btn { 
            background: transparent; 
            border: 2px solid var(--primary-color); 
            color: var(--primary-color); 
        }
        
        .secondary-btn:hover { 
            background: rgba(228,0,43,0.05); 
            transform: translateY(-3px); 
            box-shadow: var(--shadow); 
        }
        
        /* Gambar logo */
        .telkomsel-logo { 
            width: 100%; 
            max-width: 450px; 
            height: auto; 
            filter: drop-shadow(0 15px 30px rgba(0,0,0,0.2)); 
            animation: floatLogo 8s ease-in-out infinite; 
            transition: var(--transition); 
            position: relative;
        }
        
        .telkomsel-logo::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle, rgba(228,0,43,0.1) 0%, rgba(228,0,43,0) 70%);
            border-radius: 50%;
            z-index: -1;
            animation: pulseGlow 4s ease-in-out infinite;
        }
        
        @keyframes floatLogo { 
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); } 
            33% { transform: translateY(-20px) rotate(5deg) scale(1.05); } 
            66% { transform: translateY(10px) rotate(-3deg) scale(0.95); } 
        }
        
        @keyframes pulseGlow {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.15); }
        }
        
        .telkomsel-logo:hover { 
            transform: scale(1.1) rotate(5deg); 
            animation-play-state: paused;
        }
        
        /* Toggle mode gelap */
        .dark-mode-toggle { 
            position: fixed; 
            bottom: 25px; 
            right: 25px; 
            width: 55px; 
            height: 55px; 
            border-radius: 50%; 
            background: var(--primary-color); 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            cursor: pointer; 
            box-shadow: var(--shadow); 
            transition: var(--transition); 
            z-index: 100; 
            font-size: 1.2rem;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: bounce 3s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        
        .dark-mode-toggle:hover { 
            transform: rotate(15deg) scale(1.1); 
            animation: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .dark-mode .dark-mode-toggle { 
            background: var(--secondary-color); 
            color: #333;
        }
        
        /* Footer */
        footer { 
            margin-top: 80px; 
            text-align: center; 
            padding: 30px; 
            color: #666; 
            animation: fadeIn 0.8s ease-out 1.3s both; 
            backdrop-filter: blur(15px);
            background: var(--card-light);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }
        
        .dark-mode footer { 
            color: #999; 
            background: var(--card-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        footer p:first-child {
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        footer p:last-child {
            font-size: 0.9rem;
            opacity: 0.7;
        }
        
        /* Background animasi */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .bg-element {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(228,0,43,0.05) 0%, rgba(228,0,43,0) 70%);
            animation: floatBg 20s infinite linear;
        }
        
        @keyframes floatBg {
            0% { transform: translate(0vw, 0vh) scale(1); opacity: 0; }
            10% { opacity: 0.5; }
            25% { transform: translate(40vw, 30vh) scale(1.5); }
            50% { transform: translate(80vw, 70vh) scale(0.9); opacity: 0.8; }
            75% { transform: translate(30vw, 85vh) scale(1.2); }
            90% { opacity: 0.5; }
            100% { transform: translate(0vw, 0vh) scale(1); opacity: 0; }
        }
        
        /* Partikel */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary-color);
            border-radius: 50%;
            animation: particleFloat 10s infinite linear;
            opacity: 0;
        }
        
        @keyframes particleFloat {
            0% { transform: translateY(100vh) translateX(0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.7; }
            90% { opacity: 0.7; }
            100% { transform: translateY(-150px) translateX(150px) rotate(360deg); opacity: 0; }
        }
        
        /* Responsif */
        @media (max-width: 900px) { 
            .main-content { flex-direction: column; text-align: center; } 
            h1 { font-size: 2.5rem; } 
            .feature { justify-content: center; } 
            .cta-buttons { justify-content: center; } 
            .description { max-width: 100%; }
        }
        
        @media (max-width: 600px) { 
            header { flex-direction: column; gap: 20px; padding: 20px; } 
            nav { width: 100%; justify-content: center; flex-wrap: wrap; } 
            .nav-btn { padding: 10px 18px; font-size: 0.9rem; } 
            h1 { font-size: 2rem; } 
            .description { font-size: 1.1rem; } 
            .cta-buttons { flex-direction: column; } 
            .cta-btn { justify-content: center; }
            .logo-text { font-size: 22px; }
            .logo { width: 60px; height: 60px; }
        }
    </style>
</head>
<body>
    <div class="animated-bg" id="animatedBg"></div>
    
    <div class="particles" id="particles"></div>
    
    <div class="container">
        <header>
            <div class="logo-container">
                <div class="logo">
                    <img src="https://maxsi.id/images/logo/icon-telkomsel-terbaru.png" alt="Telkomsel Logo">
                </div>
                <div class="logo-text">Telkomsel Gudang-App</div>
            </div>
            <nav>
                @auth
                    @if (Auth::user()->role === 'superadmin')
                        <a href="{{ route('superadmin.dashboard') }}" class="nav-btn dashboard-btn">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @elseif (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-btn dashboard-btn">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-btn login-btn" style="border:none; background:none; cursor:pointer;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-btn login-btn">
                        <i class="fas fa-sign-in-alt"></i> Log in
                    </a>
                @endauth
            </nav>
        </header>
        
        <div class="main-content">
            <div class="text-content">
                <h1>Sistem Manajemen <span class="highlight">Gudang Telkomsel</span></h1>
                <p class="description">
                    Kelola inventaris gudang Anda dengan solusi canggih dari Telkomsel. 
                    Pantau stok, kelola transaksi, dan optimalkan operasional gudang Anda 
                    dengan teknologi terkini.
                </p>
                
                <div class="features">
                    <div class="feature">
                        <i class="fas fa-boxes"></i>
                        <span class="feature-text">Manajemen inventaris real-time</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-robot"></i>
                        <span class="feature-text">Otomatisasi proses gudang</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-chart-line"></i>
                        <span class="feature-text">Analitik dan pelaporan canggih</span>
                    </div>
                </div>
                
                <div class="cta-buttons">
                    @auth
                        @if (Auth::user()->role === 'superadmin')
                            <a href="{{ route('superadmin.dashboard') }}" class="cta-btn primary-btn">
                                <i class="fas fa-play-circle"></i> Mulai Sekarang
                            </a>
                        @elseif (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="cta-btn primary-btn">
                                <i class="fas fa-play-circle"></i> Mulai Sekarang
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="cta-btn primary-btn">
                            <i class="fas fa-play-circle"></i> Mulai Sekarang
                        </a>
                    @endauth
                </div>
            </div>
            
            <div class="image-content">
                <img class="telkomsel-logo" src="https://maxsi.id/images/logo/icon-telkomsel-terbaru.png" alt="Telkomsel Logo">
            </div>
        </div>

        <footer>
            <p>&copy; 2023 Telkomsel Warehouse Management System. All rights reserved.</p>
            <p>Dibuat dengan ❤ untuk efisiensi bisnis Anda</p>
        </footer>
    </div>
    
    <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon"></i>
    </div>

    <script>
        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        // Cek preferensi mode gelap pengguna
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        }
        
        darkModeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            const isDarkMode = body.classList.contains('dark-mode');
            darkModeToggle.innerHTML = isDarkMode 
                ? '<i class="fas fa-sun"></i>' 
                : '<i class="fas fa-moon"></i>';
                
            // Simpan preferensi pengguna
            localStorage.setItem('darkMode', isDarkMode ? 'enabled' : 'disabled');
        });

        // Animasi fitur
        const features = document.querySelectorAll('.feature');
        features.forEach((feature, index) => {
            feature.style.opacity = '0';
            feature.style.transform = 'translateX(-20px)';
            feature.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            setTimeout(() => {
                feature.style.opacity = '1';
                feature.style.transform = 'translateX(0)';
            }, 500 + (index * 200));
        });

        // Background animasi
        const animatedBg = document.getElementById('animatedBg');
        for (let i = 0; i < 8; i++) {
            const element = document.createElement('div');
            element.classList.add('bg-element');
            const size = Math.random() * 400 + 200;
            element.style.width = ${size}px;
            element.style.height = ${size}px;
            element.style.left = ${Math.random() * 100}vw;
            element.style.top = ${Math.random() * 100}vh;
            element.style.animationDuration = ${Math.random() * 30 + 30}s;
            element.style.animationDelay = ${Math.random() * 10}s;
            animatedBg.appendChild(element);
        }
        
        // Partikel
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            particle.style.left = ${Math.random() * 100}vw;
            particle.style.animationDuration = ${Math.random() * 15 + 10}s;
            particle.style.animationDelay = ${Math.random() * 5}s;
            particle.style.background = rgba(228, 0, 43, ${Math.random() * 0.5 + 0.3});
            particlesContainer.appendChild(particle);
        }
        
        // Efek hover pada kartu
        const cards = document.querySelectorAll('header, footer');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
                card.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.1)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = 'var(--shadow)';
            });
        });
        
        // Efek parallax pada scroll
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const bgElements = document.querySelectorAll('.bg-element');
            const particles = document.querySelectorAll('.particle');
            
            bgElements.forEach(element => {
                const speed = 0.3;
                element.style.transform = translateY(${scrolled * speed}px);
            });
            
            particles.forEach(particle => {
                const speed = 0.5;
                particle.style.transform = translateY(${scrolled * speed}px);
            });
        });
        
        // Animasi teks bergerak
        const highlight = document.querySelector('.highlight');
        highlight.addEventListener('mouseenter', () => {
            highlight.style.transform = 'scale(1.05)';
        });
        
        highlight.addEventListener('mouseleave', () => {
            highlight.style.transform = 'scale(1)';
        });
    </script>
</body>
</html>