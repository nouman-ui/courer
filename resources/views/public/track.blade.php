<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Shipment | Logistics Hub</title>

    <style>
        :root {

            --bg-base: #0a071a;
            --glass-bg: rgba(19, 13, 43, 0.65);
            --panel-bg: rgba(9, 14, 36, 0.4);
            --border-light: rgba(255, 255, 255, 0.08);
            --border-glow: rgba(161, 131, 255, 0.35);
            --purple: #6344f9;
            --purple-glow: #a183ff;
            --purple-accent: #d483ff;
            --green: #00e676;
            --red: #ff4a5a;
            --text-main: #ffffff;
            --text-muted: #b4aed6;
        }


        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--bg-base);
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 68, 249, 0.35) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(161, 131, 255, 0.2) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(212, 131, 255, 0.12) 0px, transparent 60%);
            background-attachment: fixed;
            color: var(--text-main);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1200px;
            padding: 20px;
        }


        .track-container {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border: 1px solid var(--border-light);
            padding: 45px 35px;
            border-radius: 24px;
            width: 100%;
            max-width: 680px;
            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.45),
                0 0 60px rgba(99, 68, 249, 0.15),
                0 1px 3px rgba(255, 255, 255, 0.2) inset;

            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: border-color 0.4s, box-shadow 0.4s, transform 0.1s ease-out;
            animation: cardPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
        }

        .track-container:hover {
            border-color: var(--border-glow);
            box-shadow: 0 40px 90px rgba(0, 0, 0, 0.6), 0 0 40px rgba(161, 131, 255, 0.15);
        }


        .elevate-h2 { transform: translateZ(40px); }
        .elevate-form { transform: translateZ(30px); }
        .elevate-panel { transform: translateZ(20px); }

        h2 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #fff 0%, var(--purple-glow) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 25px;
        }


        form {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        input[type="text"] {
            flex-grow: 1;
            padding: 15px;
            border-radius: 12px;
            background: rgba(10, 7, 26, 0.6);
            border: 1px solid var(--border-light);
            color: white;
            font-size: 14px;
            transition: all 0.3s;
            outline: none;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.25);
        }

        input[type="text"]:focus {
            border-color: var(--purple-glow);
            box-shadow: 0 0 15px rgba(161, 131, 255, 0.2), inset 0 2px 6px rgba(0,0,0,0.25);
        }

        .btn-primary {
            width: auto;
            padding: 0 30px;
            background: linear-gradient(135deg, var(--purple) 0%, #4c29e6 100%);
            color: var(--text-main);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 5px 20px rgba(99, 68, 249, 0.35);
        }

        .btn-primary:hover {
            filter: brightness(1.2);
            box-shadow: 0 10px 25px rgba(161, 131, 255, 0.4);
        }


        .panel {
            background: var(--panel-bg);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            padding: 25px;
            text-align: left;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.15);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .tracking-id {
            font-size: 20px;
            color: var(--purple-accent);
            font-weight: 700;
            font-family: monospace;
            text-shadow: 0 0 12px rgba(212, 131, 255, 0.4);
        }


        .timeline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 40px 0 20px 0;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.06);
            z-index: 1;
            border-radius: 2px;
        }

        .timeline-progress {
            position: absolute;
            top: 25px;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--purple) 0%, var(--purple-accent) 100%);
            z-index: 2;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 2px;
            box-shadow: 0 0 10px var(--purple-glow);
        }

        .step {
            position: relative;
            z-index: 3;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            width: 80px;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #120e2e;
            border: 2px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 18px;
            color: rgba(255,255,255,0.4);
            transition: all 0.4s ease;
        }

        .step.active .step-icon {
            border-color: var(--purple-accent);
            background: var(--purple);
            box-shadow: 0 0 20px rgba(99, 68, 249, 0.6);
            color: white;
        }

        .step.active {
            color: white;
            font-weight: 700;
        }


        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            font-size: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 20px;
            margin-top: 30px;
        }

        .info-label {
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            display: block;
            margin-bottom: 4px;
        }

        
        @media (max-width: 580px) {
            .track-container { padding: 35px 20px; }
            h2 { font-size: 21px; }
            form { flex-direction: column; gap: 10px; }
            .btn-primary { padding: 15px; width: 100%; }
            .panel-header { flex-direction: column; gap: 12px; }
            .panel-header div:last-child { text-align: left !important; }
            .info-grid { grid-template-columns: 1fr; gap: 15px; }
            .step { width: 65px; font-size: 11px; }
            .step-icon { width: 42px; height: 42px; font-size: 16px; }
            .timeline::before, .timeline-progress { top: 21px; }
        }

        @keyframes cardPop {
            from { opacity: 0; transform: scale(0.95) translateY(30px) translateZ(-100px); }
            to { opacity: 1; transform: scale(1) translateY(0) translateZ(0); }
        }
    </style>
</head>
<body>

    <div class="track-container" id="trackCard">
        <div style="text-align: center;">
            <h2 class="elevate-h2">Track Your Package</h2>
            <p class="subtitle">Enter your unique 12-digit configuration tracking code</p>

            <form action="{{ route('public.track.search') }}" method="GET" class="elevate-form">
                <input type="text" name="tracking_number" placeholder="e.g., TRK-10023495" value="{{ request('tracking_number') }}" required autocomplete="off">
                <button type="submit" class="btn-primary">Track</button>
            </form>

            @if(session('error'))
                <div style="color: var(--red); margin-top: -15px; margin-bottom: 25px; font-size: 13px; font-weight: 600;">❌ {{ session('error') }}</div>
            @endif
        </div>

        @if(isset($shipment))
            <div class="panel elevate-panel">
                <div class="panel-header">
                    <div>
                        <span class="info-label">Tracking ID</span>
                        <h4 class="tracking-id">{{ $shipment->tracking_number }}</h4>
                    </div>
                    <div style="text-align: right;">
                        <span class="info-label">Current State</span>
                        <div style="font-weight: 700; color: var(--purple-glow); font-size: 15px; margin-top: 4px;">{{ $shipment->status }}</div>
                    </div>
                </div>

                @php
                    $statusWeight = ['Picked Up' => 10, 'In Transit' => 50, 'Delivered' => 100, 'Cancelled' => 0];
                    $currentProgress = $statusWeight[$shipment->status] ?? 0;
                @endphp

                <div class="timeline">
                    <div class="timeline-progress" style="width: {{ $currentProgress }}%;"></div>

                    <div class="step {{ $currentProgress >= 10 ? 'active' : '' }}">
                        <div class="step-icon">📦</div>
                        <div>Picked Up</div>
                    </div>

                    <div class="step {{ $currentProgress >= 50 ? 'active' : '' }}">
                        <div class="step-icon">🚚</div>
                        <div>In Transit</div>
                    </div>

                    <div class="step {{ $currentProgress >= 100 ? 'active' : '' }}">
                        <div class="step-icon">✅</div>
                        <div>Delivered</div>
                    </div>
                </div>

                <div class="info-grid">
                    <div>
                        <span class="info-label">Recipient Name</span>
                        <p style="font-weight: 600; font-size: 15px;">{{ $shipment->receiver_name }}</p>
                    </div>
                    <div>
                        <span class="info-label">Destination Address</span>
                        <p style="font-weight: 600; font-size: 15px; color: var(--text-muted); font-weight: 500;">{{ $shipment->receiver_address }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- 3D Perspective Animation Control Script Engine Component -->
    <script>
        const card = document.getElementById('trackCard');
        const threshold = 10; /* Perspective tilt boundary cap parameter limits */

        function handleMove(e) {
            const { clientX, clientY } = e.touches ? e.touches[0] : e;
            const rect = card.getBoundingClientRect();

            // Spatial normalization metrics mapping
            const x = (clientX - rect.left) / rect.width - 0.5;
            const y = (clientY - rect.top) / rect.height - 0.5;

            card.style.setProperty('--rx', `${-(y * threshold).toFixed(2)}deg`);
            card.style.setProperty('--ry', `${(x * threshold).toFixed(2)}deg`);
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
