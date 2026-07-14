<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>
    <style>
        :root {

            --bg-base: #0c061a;
            --glass-bg: rgba(22, 11, 42, 0.65);
            --panel-bg: rgba(14, 7, 28, 0.4);
            --border-light: rgba(240, 180, 255, 0.09);
            --border-glow: rgba(230, 130, 255, 0.25);
            --purple-core: #6c2df5;
            --purple-bright: #bf55ec;
            --purple-glow: #e0a3ff;
            --magenta-accent: #f035a2;
            --text-main: #fbf9ff;
            --text-muted: #cbbada;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-base);
            background-image:
                radial-gradient(at 0% 0%, rgba(108, 45, 245, 0.45) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(240, 53, 162, 0.2) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(191, 85, 236, 0.15) 0px, transparent 60%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            perspective: 1200px;
        }


        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }


        .sidebar {
            background: rgba(14, 7, 28, 0.65);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-right: 1px solid var(--border-light);
            padding: 45px 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .nav-brand {
            font-weight: 900;
            font-size: 18px;
            padding: 0 24px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #fff 0%, var(--purple-glow) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            margin-top: 45px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-item {
            display: block;
            padding: 14px 24px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            position: relative;
        }

        .nav-item:hover {
            color: var(--text-main);
            background: rgba(240, 180, 255, 0.04);
            padding-left: 28px;
        }

        .nav-item.active {
            color: var(--text-main);
            background: linear-gradient(90deg, rgba(108, 45, 245, 0.25) 0%, transparent 100%);
            font-weight: 700;
        }

        .nav-item.active::before {
            content: ''; position: absolute; left: 0; top: 20%; height: 60%; width: 4px;
            background: var(--purple-bright); box-shadow: 0 0 15px var(--purple-bright); border-radius: 0 4px 4px 0;
        }


        .main-content {
            padding: 40px 50px;
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            transform-style: preserve-3d;
            animation: sheetEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .alert-success {
            background: rgba(191, 85, 236, 0.15);
            border: 1px solid var(--purple-bright);
            color: var(--purple-glow);
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(191, 85, 236, 0.1);
        }

        header h1 {
            background: linear-gradient(135deg, #fff 0%, var(--purple-glow) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }


        .panel {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 35px;
            box-shadow:
                0 15px 40px rgba(0, 0, 0, 0.4),
                0 30px 65px rgba(12, 6, 26, 0.6),
                0 1px 3px rgba(255, 255, 255, 0.15) inset;
            margin-bottom: 35px;
            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: border-color 0.4s, box-shadow 0.4s, transform 0.1s ease-out;
        }

        .panel:hover {
            border-color: var(--border-glow);
            box-shadow:
                0 35px 80px rgba(0, 0, 0, 0.55),
                0 0 45px rgba(191, 85, 236, 0.12),
                0 1px 4px rgba(255, 255, 255, 0.25) inset;
        }

        .form-row-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
            transform-style: preserve-3d;
        }

        .form-group { display: flex; flex-direction: column; transform: translateZ(15px); }
        label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); margin-bottom: 8px; }


        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%; padding: 15px 18px; background: rgba(12, 6, 26, 0.6);
            border: 1px solid var(--border-light); border-radius: 12px; color: var(--text-main);
            font-size: 14px; outline: none; box-sizing: border-box;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        input:focus {
            border-color: var(--purple-bright); background: rgba(12, 6, 26, 0.8);
            box-shadow: 0 0 25px rgba(191, 85, 236, 0.25); transform: scale(1.015) translateZ(10px);
        }

        .btn-primary {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, var(--purple-core) 0%, #4d13c4 100%);
            color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 15px 28px; border-radius: 12px; font-weight: 700; font-size: 14px;
            letter-spacing: 0.5px; cursor: pointer; transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 6px 24px rgba(108, 45, 245, 0.35); transform: translateZ(20px);
            text-transform: uppercase;
            text-align: center;
        }
        .btn-primary:hover {
            filter: brightness(1.2); transform: translateY(-3px) translateZ(30px);
            box-shadow: 0 18px 35px rgba(191, 85, 236, 0.45);
        }

        /* Responsive Configuration Grid Breaks */
        @media (max-width: 992px) {
            .dashboard-layout { grid-template-columns: 1fr; }
            .sidebar { padding: 25px 20px; border-right: none; border-bottom: 1px solid var(--border-light); }
            .nav-links { margin-top: 20px; flex-direction: row; flex-wrap: wrap; gap: 10px; }
            .nav-item { padding: 8px 16px; border-radius: 6px; }
            .nav-item.active::before { display: none; }
            .nav-item.active { background: rgba(108, 45, 245, 0.25); }
            .main-content { padding: 30px 20px; }
        }

        @media (max-width: 576px) {
            .panel { padding: 25px 20px; }
        }

        @keyframes sheetEnter { from { opacity: 0; transform: translateY(30px) translateZ(-80px); } to { opacity: 1; transform: translateY(0) translateZ(0); } }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div>
                <div class="nav-brand">COURIER SYSTEM</div>
                <div class="nav-links">
                    <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="nav-item active">Account Settings</a>
                </div>
            </div>
        </aside>

        <main class="main-content">
            @if (session('success'))
                <div class="alert-success">✨ {{ session('success') }}</div>
            @endif

            <header style="margin-bottom: 35px; transform: translateZ(10px);">
                <h1 style="font-size: 26px; font-weight: 800; letter-spacing: -0.5px;">Account Settings</h1>
                <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                    Manage profile configurations. Clearance level:
                    <strong style="color: var(--purple-bright);">{{ strtoupper(auth()->user()->role) }}</strong>
                </p>
            </header>

            <div class="panel tilt-matrix" id="settingsPanel">
                <h3 style="font-size: 16px; margin-bottom: 25px; font-weight: 700; color: var(--purple-bright); transform: translateZ(10px);">Profile Matrix Configurations</h3>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-row-grid">
                        <div class="form-group">
                            <label>Display Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Email Node Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Phone / Username Identifier</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" required autocomplete="off">
                        </div>
                    </div>

                    <hr style="border: 0; border-top: 1px solid rgba(240, 180, 255, 0.08); margin: 35px 0; transform: translateZ(5px);">

                    <h3 style="font-size: 15px; margin-bottom: 20px; font-weight: 700; color: var(--magenta-accent); transform: translateZ(10px);">Security Parameter Access Keys (Optional)</h3>

                    <div class="form-row-grid" style="margin-bottom: 30px;">
                        <div class="form-group">
                            <label>New Access Key Code</label>
                            <input type="password" name="password" placeholder="••••••••" autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label>Confirm Access Key Code</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" autocomplete="new-password">
                        </div>
                    </div>

                    <div style="max-width: 220px; transform-style: preserve-3d;">
                        <button type="submit" class="btn-primary">Save Grid Settings</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        const card = document.getElementById('settingsPanel');
        const degreesCap = 6;

        function handleMove(e) {
            const { clientX, clientY } = e.touches ? e.touches[0] : e;
            const boundary = card.getBoundingClientRect();
            const x = (clientX - boundary.left) / boundary.width - 0.5;
            const y = (clientY - boundary.top) / boundary.height - 0.5;

            card.style.setProperty('--rx', `${-(y * degreesCap).toFixed(2)}deg`);
            card.style.setProperty('--ry', `${(x * degreesCap).toFixed(2)}deg`);
        }

        function resetCard() {
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
        }

        card.addEventListener('mousemove', handleMove);
        card.addEventListener('mouseleave', resetCard);
        card.addEventListener('touchmove', handleMove, { passive: true });
        card.addEventListener('touchend', resetCard);
    </script>
</body>
</html>
