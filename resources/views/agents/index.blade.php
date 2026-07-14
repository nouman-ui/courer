<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System - Manage Agents</title>
    <style>
        :root {

            --bg-dark: #090d22;
            --card-bg: #111634;
            --glass-bg: rgba(17, 22, 52, 0.45);
            --border-light: rgba(255, 255, 255, 0.06);
            --purple: #6344f9;
            --purple-glow: #a183ff;
            --cyan: #00f2fe;
            --green: #05c46b;
            --text-main: #ffffff;
            --text-muted: #8fa0dd;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;

            perspective: 1200px;
            background-image:
                radial-gradient(circle at 85% 15%, rgba(99, 68, 249, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 15% 75%, rgba(0, 242, 254, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
        }


        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }


        .sidebar {
            background: rgba(17, 22, 52, 0.6);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-right: 1px solid var(--border-light);
            padding: 45px 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .nav-brand {
            color: var(--text-main);
            font-weight: 800;
            font-size: 16px;
            padding: 0 24px;
            letter-spacing: 1px;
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
            background: rgba(255, 255, 255, 0.02);
            padding-left: 28px;
        }

        .nav-item.active {
            color: var(--text-main);
            background: linear-gradient(90deg, rgba(99, 68, 249, 0.15) 0%, transparent 100%);
            font-weight: 600;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3px;
            background: var(--purple-glow);
            box-shadow: 0 0 10px var(--purple-glow);
            border-radius: 0 4px 4px 0;
        }

        /* Workspace Main Sheet Wrapper */
        .main-content {
            padding: 40px 50px;
            max-width: 1300px;
            width: 100%;
            margin: 0 auto;
            transform-style: preserve-3d;
            animation: sheetFadeIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }


        .panel {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 35px;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.3),
                0 1px 2px rgba(255, 255, 255, 0.1) inset;
            position: relative;
            overflow: hidden;
            transform: translateZ(0px);
            transform-style: preserve-3d;
            transition:
                border-color 0.5s ease,
                box-shadow 0.5s ease,
                transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }


        .panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, transparent 40%);
            pointer-events: none;
            transition: transform 0.5s ease;
        }


        .panel:hover {
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow:
                0 30px 60px rgba(0, 0, 0, 0.5),
                0 0 40px rgba(99, 68, 249, 0.05),
                0 1px 3px rgba(255, 255, 255, 0.2) inset;
            transform: translateY(-4px) translateZ(20px) rotateX(1deg);
        }

        .panel:hover::before {
            transform: scale(1.1) translate(10px, 10px);
        }


        .form-grid-two {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .form-grid-three {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 14px 18px;
            background: rgba(9, 13, 34, 0.5);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            color: var(--text-main);
            font-size: 14px;
            outline: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }


        select option {
            background-color: var(--card-bg);
            color: var(--text-main);
        }

        input:focus, select:focus {
            border-color: var(--purple-glow);
            background: rgba(9, 13, 34, 0.75);
            box-shadow:
                0 0 20px rgba(161, 131, 255, 0.15),
                0 2px 5px rgba(0, 0, 0, 0.2) inset;
            transform: translateZ(5px);
        }

        input::placeholder {
            color: rgba(143, 160, 221, 0.25);
        }


        .btn-primary {
            background: linear-gradient(135deg, var(--purple) 0%, #4b26df 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 14px 28px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            box-shadow: 0 4px 20px rgba(99, 68, 249, 0.25);
            transform: translateZ(0px);
        }

        .btn-primary:hover {
            filter: brightness(1.15);
            transform: translateY(-2px) translateZ(10px);
            box-shadow: 0 15px 30px rgba(161, 131, 255, 0.45);
        }


        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            color: var(--text-main);
            font-size: 14px;
            min-width: 650px;
        }

        table th {
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            font-size: 11px;
            color: var(--text-muted);
            padding: 16px 14px;
        }

        table tbody tr {
            border-bottom: 1px solid var(--border-light) !important;
            transition: background-color 0.25s ease;
        }

        table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.015) !important;
        }


        .alert-success {
            background: rgba(5, 196, 107, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(5, 196, 107, 0.25);
            color: #7bfec3;
            padding: 16px 24px;
            border-radius: 12px;
            margin-bottom: 35px;
            font-size: 14px;
            font-weight: 500;
            animation: alertSlideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.15) both;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--green);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--green);
        }


        @media (max-width: 992px) {
            .dashboard-layout {
                grid-template-columns: 1fr;
            }
            .sidebar {
                padding: 25px 20px;
                border-right: none;
                border-bottom: 1px solid var(--border-light);
            }
            .nav-links {
                margin-top: 20px;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 10px;
            }
            .nav-item {
                padding: 8px 16px;
                border-radius: 6px;
            }
            .nav-item.active::before {
                display: none;
            }
            .nav-item.active {
                background: rgba(99, 68, 249, 0.2);
            }
            .main-content {
                padding: 30px 20px;
            }
        }

        @media (max-width: 576px) {
            .panel {
                padding: 24px 20px;
            }
            .btn-primary {
                max-width: 100% !important;
            }
        }

      
        @keyframes sheetFadeIn {
            from { opacity: 0; transform: translateY(30px) translateZ(-60px) rotateX(-2deg); }
            to { opacity: 1; transform: translateY(0) translateZ(0) rotateX(0deg); }
        }

        @keyframes alertSlideIn {
            from { opacity: 0; transform: translateY(-20px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div>
                <div class="nav-brand">Courier System</div>
                <div class="nav-links">
                    <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                    <a href="{{ route('shipments.create') }}" class="nav-item">New Courier</a>
                    <a href="{{ route('shipments.track_form') }}" class="nav-item">Track Shipment</a>
                    <a href="{{ route('agents.index') }}" class="nav-item active">Manage Agents</a>
                </div>
            </div>
        </aside>

        <main class="main-content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <header style="margin-bottom: 40px; transform: translateZ(10px);">
                <h1 style="font-size: 28px; font-weight: 600; letter-spacing: -0.6px; margin-bottom: 6px;">Field Agent Directory</h1>
                <p style="font-size: 14px; color: var(--text-muted);">Register courier delivery staff and assign hub placements</p>
            </header>

            <div class="panel" style="margin-bottom: 40px;">
                <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 24px; color: var(--purple-glow); transform: translateZ(15px);">Onboard New Field Agent</h3>
                <form action="{{ route('agents.store') }}" method="POST" style="transform-style: preserve-3d;">
                    @csrf
                    <div class="form-grid-two">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" required placeholder="Agent Name">
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" required placeholder="agent.code">
                        </div>
                    </div>

                    <div class="form-grid-three">
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" required placeholder="agent@courier.com">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label>Assigned Hub Station</label>
                            <select name="branch_id" required>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->city }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-primary" style="margin-top: 30px; max-width: 220px;">Register Staff Member</button>
                </form>
            </div>

            <div class="panel">
                <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 24px; color: var(--cyan); transform: translateZ(15px);">Active Staff Roster</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr style="border-bottom: 1px solid var(--border-light); color: var(--text-muted);">
                                <th style="padding: 16px 14px;">Name</th>
                                <th style="padding: 16px 14px;">Username</th>
                                <th style="padding: 16px 14px;">Email</th>
                                <th style="padding: 16px 14px;">Station Hub Assignment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($agents as $agent)
                                <tr>
                                    <td style="padding: 16px 14px; font-weight: 500;">{{ $agent->name }}</td>
                                    <td style="padding: 16px 14px; color: var(--purple-glow);">{{ $agent->username }}</td>
                                    <td style="padding: 16px 14px; color: var(--text-muted);">{{ $agent->email }}</td>
                                    <td style="padding: 16px 14px;">
                                        <span style="color: var(--cyan);">{{ $agent->branch->name ?? 'Unassigned' }}</span>
                                        <span style="color: var(--text-muted); font-size: 13px;">({{ $agent->branch->city ?? '' }})</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 40px; text-align: center; color: var(--text-muted); font-size: 13px;">No field agents registered onto system nodes yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
