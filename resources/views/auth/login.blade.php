<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Courier Express - Login</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-base: #060919;
            --brand-primary: #5a4cf5;
            --brand-gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            width: 100%;
            height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            overflow: hidden;
        }

        .app-container {
            display: flex;
            width: 100%;
            height: 100vh;
            background: url("{{ asset('asset/images/Loginpage5.png') }}") no-repeat center center;
            background-size: cover;
            position: relative;
        }

       
        .header-logo-badge {
            width: 38px;
            height: 38px;
            background: var(--brand-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.3);
            overflow: hidden;
            padding: 6px;
        }

        .header-logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .avatar-branding-circle {
            width: 74px;
            height: 74px;
            background: rgba(99, 102, 241, 0.12);
            border: 1px solid rgba(99, 102, 241, 0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.6rem;
            box-shadow: 0 0 25px rgba(99, 102, 241, 0.15);
        }

        .center-logo-badge {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
            overflow: hidden;
            padding: 6px;
        }

        .center-logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .left-panel {
            width: 58%;
            height: 100%;
            position: relative;
            padding: 4rem 4.5rem 3rem 4.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(to right, rgba(6, 9, 25, 0.2) 30%, rgba(6, 9, 25, 0.6) 100%);
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            z-index: 5;
        }

        .brand-title h2 {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1;
        }

        .brand-title p {
            font-size: 9px;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 600;
            margin-top: 3px;
        }

        .hero-center-content {
            margin-top: auto;
            margin-bottom: auto;
            width: 100%;
            max-width: 580px;
            z-index: 5;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        .hero-desc {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 2.5rem;
            max-width: 440px;
        }

        .badge-row {
            display: flex;
            gap: 0.85rem;
            margin-bottom: 3rem;
        }

        .feature-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 0.65rem 1.1rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .feature-card i {
            color: #8b5cf6;
            font-size: 0.95rem;
        }

        .tracking-route-visual {
            position: relative;
            height: 40px;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
        }

        .route-line-base {
            position: absolute;
            width: 100%;
            height: 2px;
            border-top: 2px dashed rgba(139, 92, 246, 0.2);
        }

        .route-line-active {
            position: absolute;
            width: 70%;
            height: 3px;
            background: linear-gradient(to right, #6366f1, #d946ef);
            box-shadow: 0 0 25px 4px rgba(139, 92, 246, 0.5);
            border-radius: 2px;
        }

        .map-node {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 0 15px 5px rgba(99, 102, 241, 0.8);
        }
        .node-a { left: 15%; }
        .node-b { left: 45%; }
        .node-c { left: 70%; }

        .stats-tray-container {
            background: rgba(13, 17, 34, 0.6);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 1.5rem 2.2rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .stat-item {
            position: relative;
        }

        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 15%;
            height: 70%;
            width: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .stat-counter-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .stat-counter-row i {
            font-size: 1.15rem;
            color: #8b5cf6;
        }

        .stat-counter-row h3 {
            font-size: 1.45rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .stat-item p {
            font-size: 0.78rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .panel-footer-note {
            font-size: 0.78rem;
            color: rgba(148, 163, 184, 0.3);
            z-index: 5;
        }


        .right-panel {
            width: 42%;
            height: 100%;
            position: relative;
            background: rgba(8, 11, 28, 0.45);
            border-left: 1px solid rgba(255, 255, 255, 0.06);
            padding: 2rem 3rem 1.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            z-index: 1;
            overflow: hidden;
        }

        .right-panel::before {
            content: '';
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, rgba(139, 92, 246, 0.08) 50%, rgba(0,0,0,0) 70%);
            z-index: -1;
            pointer-events: none;
        }

        .panel-top-bar {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            z-index: 10;
        }

        .config-toggle-box {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            padding: 4px;
            border-radius: 12px;
            display: flex;
        }

        .toggle-action-btn {
            border: none;
            background: transparent;
            color: var(--text-secondary);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .toggle-action-btn.active {
            background: rgba(99, 102, 241, 0.15);
            color: #8b5cf6;
            border: 1px solid rgba(99, 102, 241, 0.25);
        }

        .login-glass-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 24px;
            padding: 2rem 2rem;
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.55),
                        inset 0 1px 0 rgba(255,255,255,0.1);
            margin: auto 0;
            z-index: 10;
        }

        .avatar-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 0.85rem;
        }

        .login-glass-card h1 {
            font-size: 1.75rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .login-glass-card .subtitle-prompt {
            font-size: 0.85rem;
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-input-container {
            position: relative;
            margin-bottom: 0.85rem;
        }

        .form-input-container i.prefix-icon {
            position: absolute;
            left: 1.15rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(148, 163, 184, 0.4);
            font-size: 0.9rem;
        }

        .form-input-container i.suffix-icon {
            position: absolute;
            right: 1.15rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 0.9rem;
        }

        .custom-input {
            width: 100%;
            background: rgba(6, 9, 22, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 0.95rem 1rem 0.95rem 3rem;
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 0.9rem;
            outline: none;
            transition: all 0.25s ease;
        }

        .custom-input::placeholder {
            color: #475569;
        }

        .custom-input:focus {
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
            background: rgba(6, 9, 22, 0.8);
        }

        .form-meta-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.82rem;
            margin-bottom: 1.35rem;
        }

        .remember-checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: var(--text-secondary);
        }

        .remember-checkbox-label input {
            accent-color: #6366f1;
            width: 14px;
            height: 14px;
        }

        .forgot-link, .signup-link {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .forgot-link:hover, .signup-link:hover {
            color: #8b5cf6;
        }

        .action-submit-btn {
            width: 100%;
            background: #4f46e5;
            color: var(--text-primary);
            border: none;
            padding: 0.95rem;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 6px 18px rgba(80, 70, 229, 0.3);
            transition: all 0.2s ease;
        }

        .action-submit-btn:hover {
            background: #4338ca;
        }

        .section-separator {
            display: flex;
            align-items: center;
            margin: 1.25rem 0;
        }

        .line-strut {
            flex-grow: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
        }

        .separator-label {
            padding: 0 0.85rem;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .idp-grid-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.65rem;
            margin-bottom: 1.25rem;
        }

        .idp-oauth-card {
            background: rgba(6, 9, 22, 0.4);
            border: 1px solid var(--glass-border);
            padding: 0.75rem;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .idp-oauth-card:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .idp-oauth-card i.fa-google { color: #ea4335; }
        .idp-oauth-card i.fa-microsoft { color: #00a4ef; }
        .idp-oauth-card i.fa-apple { color: #ffffff; }
        .idp-oauth-card i { font-size: 1.05rem; }

        .onboarding-hint {
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-secondary);
            z-index: 10;
        }

        .onboarding-hint a {
            margin-left: 0.25rem;
        }

        .utility-footer-links {
            display: flex;
            gap: 1.5rem;
            font-size: 0.75rem;
            z-index: 10;
        }

        .utility-footer-links a {
            color: #475569;
            text-decoration: none;
        }

        .utility-footer-links a:hover {
            color: var(--text-secondary);
        }

        @media (max-width: 1100px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 2rem; }
        }
    </style>
</head>
<body>

    <div class="app-container">

        <div class="left-panel">
            <div class="brand-header">
                <div class="header-logo-badge">
                    <img src="{{ asset('asset/images/Logo1-removebg-preview.png') }}" alt="Logo">
                </div>
                <div class="brand-title">
                    <h2>COURIER</h2>
                    <p>Management System</p>
                </div>
            </div>

            <div class="hero-center-content">
                <h1 class="hero-title">Delivering<br>Excellence</h1>
                <p class="hero-desc">Smart courier management system to streamline your logistics operations.</p>

                <div class="badge-row">
                    <div class="feature-card">
                        <i class="fa-solid fa-cube"></i>
                        <span>Real-time Tracking</span>
                    </div>
                    <div class="feature-card">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Secure & Reliable</span>
                    </div>
                    <div class="feature-card">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Analytics Dashboard</span>
                    </div>
                </div>

                <div class="tracking-route-visual">
                    <div class="route-line-base"></div>
                    <div class="route-line-active"></div>
                    <div class="map-node node-a"></div>
                    <div class="map-node node-b"></div>
                    <div class="map-node node-c"></div>
                </div>

                <div class="stats-tray-container">
                    <div class="stat-item">
                        <div class="stat-counter-row">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <h3>12,540</h3>
                        </div>
                        <p>Total Shipments</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-counter-row">
                            <i class="fa-solid fa-circle-check"></i>
                            <h3>9,450</h3>
                        </div>
                        <p>Delivered</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-counter-row">
                            <i class="fa-solid fa-truck-fast"></i>
                            <h3>2,430</h3>
                        </div>
                        <p>In Transit</p>
                    </div>
                    <div class="stat-item">
                        <div class="stat-counter-row">
                            <i class="fa-solid fa-network-wired"></i>
                            <h3>320</h3>
                        </div>
                        <p>Branches</p>
                    </div>
                </div>
            </div>

            <p class="panel-footer-note">© {{ date('Y') }} Courier Management System. All rights reserved.</p>
        </div>

        <div class="right-panel">
            <div class="panel-top-bar">
                <div class="config-toggle-box">
                    <button class="toggle-action-btn"><i class="fa-regular fa-moon"></i></button>
                    <button class="toggle-action-btn active"><i class="fa-solid fa-sun"></i></button>
                </div>
            </div>

            <div class="login-glass-card">
                <div class="avatar-wrapper">
                    <div class="avatar-branding-circle">
                        <div class="center-logo-badge">
                            <img src="{{ asset('asset/images/Logo1-removebg-preview.png') }}" alt="Logo">
                        </div>
                    </div>
                </div>
                <h1>Welcome Back!</h1>
                <p class="subtitle-prompt">Sign in to continue to your account</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="form-input-container">
                        <i class="fa-regular fa-user prefix-icon"></i>
                        <input type="text" name="email" placeholder="Email or Username" class="custom-input" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="form-input-container">
                        <i class="fa-solid fa-lock prefix-icon"></i>
                        <input type="password" name="password" placeholder="Password" class="custom-input" required>
                        <i class="fa-regular fa-eye suffix-icon"></i>
                    </div>

                    <div class="form-meta-row">
                        <label class="remember-checkbox-label">
                            <input type="checkbox" name="remember">
                            <span>Remember Me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="action-submit-btn">
                        <span>Sign In</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="section-separator">
                    <div class="line-strut"></div>
                    <span class="separator-label">or continue with</span>
                    <div class="line-strut"></div>
                </div>

                <div class="idp-grid-container">

    <a href="{{ url('auth/google') }}" class="idp-oauth-card">
        <i class="fa-brands fa-google"></i>
    </a>


    <a href="{{ url('auth/microsoft') }}" class="idp-oauth-card">
        <i class="fa-brands fa-microsoft"></i>
    </a>


    <a href="{{ url('auth/apple') }}" class="idp-oauth-card">
        <i class="fa-brands fa-apple"></i>
    </a>
</div>

                <p class="onboarding-hint">
                    Don't have an account?
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="signup-link">Sign up</a>
                    @endif
                </p>
            </div>

            <div class="utility-footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Support</a>
                <a href="#">Contact Us</a>
            </div>
        </div>

    </div>

</body>

<script>
document.querySelectorAll('.input-action-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        });
    });
    </script>
</html>
