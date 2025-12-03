<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AYANSH INDUSTRIAL SECURITY SERVICES</title>
    <style>
        :root {
            --login-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --login-container-bg: #ffffff;
            --login-text-primary: #2d3748;
            --login-text-secondary: #718096;
            --login-input-bg: #f7fafc;
            --login-input-border: #e2e8f0;
            --login-link-color: #667eea;
        }
        
        [data-theme="dark"] {
            --login-bg: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            --login-container-bg: #2d2d2d;
            --login-text-primary: #ffffff;
            --login-text-secondary: #cccccc;
            --login-input-bg: #252525;
            --login-input-border: #404040;
            --login-link-color: #8b9aff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: var(--login-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: background 0.3s;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        .login-container {
            background: var(--login-container-bg);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
            transition: background-color 0.3s;
        }
        
        .theme-toggle-login {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 24px;
            z-index: 1000;
            transition: all 0.3s;
        }
        .theme-toggle-login:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-container img {
            width: 220px;
            height: auto;
            object-fit: contain;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
        }
        h1 {
            color: var(--login-text-primary);
            margin-bottom: 8px;
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.5px;
            transition: color 0.3s;
        }
        .subtitle {
            color: var(--login-text-secondary);
            text-align: center;
            margin-bottom: 35px;
            font-size: 15px;
            font-weight: 400;
            transition: color 0.3s;
        }
        .form-group {
            margin-bottom: 24px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: var(--login-text-primary);
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--login-input-border);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: var(--login-input-bg);
            color: var(--login-text-primary);
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            background: var(--login-container-bg);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 28px;
        }
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #667eea;
        }
        .remember-me label {
            margin: 0;
            font-weight: 400;
            color: var(--login-text-secondary);
            cursor: pointer;
            font-size: 14px;
        }
        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }
        .error-box {
            background: #fee;
            border: 1px solid #fcc;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;
        }
        .error-box .error {
            color: #c53030;
            font-size: 14px;
        }
        .btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }
        .btn:active {
            transform: translateY(0);
        }
        .register-link {
            text-align: center;
            margin-top: 28px;
            color: var(--login-text-secondary);
            font-size: 14px;
        }
        .register-link a {
            color: var(--login-link-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        .register-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="theme-toggle-login" onclick="toggleTheme()" title="Toggle Dark Mode">
        <span id="themeIcon">🌙</span>
    </div>
    <div class="login-container">
        <div class="logo-container">
            <img src="{{ asset('logo.webp') }}" alt="AYANSH INDUSTRIAL SECURITY SERVICES Logo" onerror="this.style.display='none'">
        </div>
        <h1>Login</h1>
        <p class="subtitle">Welcome back to AYANSH INDUSTRIAL SECURITY SERVICES</p>
        
        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div class="error">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="{{ route('register') }}">Register here</a>
        </div>
    </div>
    
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }
        
        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (icon) {
                icon.textContent = theme === 'dark' ? '☀️' : '🌙';
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });
    </script>
</body>
</html>
