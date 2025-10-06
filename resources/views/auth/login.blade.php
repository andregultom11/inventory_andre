<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Premium Inventory System</title>
    
    <!-- Bootstrap & Icon CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --telkomsel-red: #e10000;
            --telkomsel-dark-red: #b30000;
            --telkomsel-light-red: #ff3333;
            --telkomsel-gold: #d4af37;
            --telkomsel-dark: #1a1a1a;
            --telkomsel-gray: #f5f5f5;
            --text-light: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        url('images/image.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .bg-animation span {
            position: absolute;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.1),
                        0 0 20px rgba(255, 255, 255, 0.1),
                        0 0 30px rgba(255, 255, 255, 0.1),
                        0 0 40px rgba(255, 255, 255, 0.1);
            animation: animate 5s linear infinite;
        }
        
        .bg-animation span:nth-child(1) {
            top: 20%;
            left: 20%;
            animation-delay: 0s;
            animation-duration: 8s;
        }
        
        .bg-animation span:nth-child(2) {
            top: 60%;
            left: 80%;
            animation-delay: 0.5s;
            animation-duration: 10s;
        }
        
        .bg-animation span:nth-child(3) {
            top: 40%;
            left: 40%;
            animation-delay: 1.5s;
            animation-duration: 12s;
        }
        
        .bg-animation span:nth-child(4) {
            top: 66%;
            left: 30%;
            animation-delay: 2s;
            animation-duration: 7s;
        }
        
        .bg-animation span:nth-child(5) {
            top: 90%;
            left: 70%;
            animation-delay: 3s;
            animation-duration: 9s;
        }
        
        .bg-animation span:nth-child(6) {
            top: 30%;
            left: 60%;
            animation-delay: 2.5s;
            animation-duration: 11s;
        }
        
        .bg-animation span:nth-child(7) {
            top: 70%;
            left: 20%;
            animation-delay: 1s;
            animation-duration: 8s;
        }
        
        .bg-animation span:nth-child(8) {
            top: 75%;
            left: 60%;
            animation-delay: 4s;
            animation-duration: 10s;
        }
        
        .bg-animation span:nth-child(9) {
            top: 50%;
            left: 50%;
            animation-delay: 3.5s;
            animation-duration: 6s;
        }
        
        .bg-animation span:nth-child(10) {
            top: 45%;
            left: 20%;
            animation-delay: 2.5s;
            animation-duration: 9s;
        }
        
        @keyframes animate {
            0% {
                transform: scale(0) translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: scale(1) translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }
        
        .login-container {
            max-width: 380px;
            width: 100%;
            padding: 20px;
            z-index: 1;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            animation: cardAppear 0.8s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
        }
        
        .login-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
            color: white;
            text-align: center;
            padding: 20px 15px;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
            transform: rotate(30deg);
        }
        
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            position: relative;
        }
        
        .logo-icon {
            font-size: 24px;
            color: var(--telkomsel-red);
            background: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            animation: pulse 2s infinite;
        }
        
        .logo-text {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 0.5px;
            color: white;
        }
        
        .logo-text span {
            color: var(--telkomsel-gold);
            font-weight: 800;
        }
        
        .subtitle {
            font-size: 12px;
            opacity: 0.9;
            margin-top: 4px;
            font-weight: 300;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .welcome-container {
            text-align: center;
            margin-bottom: 15px;
            position: relative;
            height: 40px;
            overflow: hidden;
            background: linear-gradient(90deg, var(--telkomsel-red), var(--telkomsel-dark-red));
            border-radius: 6px;
            padding: 8px 0;
            box-shadow: 0 2px 8px rgba(225, 0, 0, 0.2);
        }
        
        .scrolling-text {
            color: white;
            font-weight: 500;
            font-size: 14px;
            white-space: nowrap;
            position: absolute;
            animation: scrollText 15s linear infinite;
            padding-left: 100%;
        }
        
        @keyframes scrollText {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-100%);
            }
        }
        
        .form-group {
            margin-bottom: 18px;
            position: relative;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--telkomsel-dark);
            margin-bottom: 6px;
            display: block;
            font-size: 13px;
        }
        
        .input-group {
            position: relative;
        }
        
        .form-control {
            padding: 10px 12px 10px 38px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #f9f9f9;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: var(--telkomsel-red);
            box-shadow: 0 0 0 3px rgba(225, 0, 0, 0.15);
            background: #fff;
        }
        
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #718096;
            font-size: 15px;
            transition: color 0.3s ease;
        }
        
        .form-control:focus + .input-icon {
            color: var(--telkomsel-red);
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: var(--telkomsel-dark);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            font-size: 12px;
        }
        
        .form-check {
            display: flex;
            align-items: center;
        }
        
        .form-check-input {
            width: 14px;
            height: 14px;
            margin-right: 6px;
            cursor: pointer;
        }
        
        .form-check-input:checked {
            background-color: var(--telkomsel-red);
            border-color: var(--telkomsel-red);
        }
        
        .form-check-label {
            color: var(--telkomsel-dark);
            cursor: pointer;
        }
        
        .forgot-link {
            color: var(--telkomsel-red);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 12px;
            display: flex;
            align-items: center;
        }
        
        .forgot-link:hover {
            color: var(--telkomsel-dark-red);
            text-decoration: underline;
        }
        
        .btn-login {
            background: linear-gradient(135deg, var(--telkomsel-red) 0%, var(--telkomsel-dark-red) 100%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(225, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(225, 0, 0, 0.4);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 18px 0;
            color: #aaa;
            font-size: 11px;
        }
        
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
        
        .divider-text {
            padding: 0 10px;
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        
        .social-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            border: 1px solid #eee;
            color: var(--telkomsel-dark);
            font-size: 13px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: var(--telkomsel-red);
        }
        
        .register-link {
            text-align: center;
            font-size: 12px;
            color: var(--telkomsel-dark);
        }
        
        .register-link a {
            color: var(--telkomsel-red);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .register-link a:hover {
            color: var(--telkomsel-dark-red);
            text-decoration: underline;
        }
        
        .footer {
            text-align: center;
            margin-top: 18px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 10px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }
        
        .footer a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
        
        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(225, 0, 0, 0.4);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(225, 0, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(225, 0, 0, 0);
            }
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 15px;
                max-width: 340px;
            }
            
            .card-body {
                padding: 18px;
            }
            
            .logo-text {
                font-size: 20px;
            }
            
            .social-login {
                flex-wrap: wrap;
            }
            
            .remember-forgot {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="card-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="logo-text">Inventory<span>Telkomsel</span></div>
                </div>
                <div class="subtitle">Hanya admin dan super_admin yang bisa masuk ke sistem ini</div>
            </div>
            <div class="card-body">
                <div class="welcome-container">
                    <div class="scrolling-text">
                        <i class="fas fa-bullhorn"></i> Selamat Datang di Sistem Pergudangan Telkomsel PematangSiantar   - Silahkan login untuk mengakses sistem - Gunakan akun yang telah diberikan - 
                    </div>
                </div>
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Masukkan Email</label>
                        <div class="input-group">
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Masukkan Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="input-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="password-toggle" id="passwordToggle">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="remember-forgot">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <div class="text-right">
    <a href="{{ route('simple.password.request') }}">Lupa Password?</a>
</div>
                    </div>
                    
                    <button type="submit" class="btn-login">Login</button>
                    
                    <div class="divider">
                        <span class="divider-text">Or continue with</span>
                    </div>
                    
                    <div class="social-login">
                        <div class="social-btn">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <div class="social-btn">
                            <i class="fab fa-microsoft"></i>
                        </div>
                        <div class="social-btn">
                            <i class="fab fa-facebook"></i>
                        </div>
                        <div class="social-btn">
                            <i class="fab fa-apple"></i>
                        </div>
                    </div>
                    
                    <div class="register-link">
                        Don't have an account? <a href="#">Request Access</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="footer">
            &copy; 2025 InventoryPro System | <a href="#">Telkomsel PematangSiantar</a> | <a href="#">Horas</a>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordInput = document.getElementById('password');
            
            passwordToggle.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordToggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
                } else {
                    passwordInput.type = 'password';
                    passwordToggle.innerHTML = '<i class="fas fa-eye"></i>';
                }
            });
            
            // Add focus effects to inputs
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
        });
    </script>
</body>
</html>