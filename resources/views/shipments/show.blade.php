<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Status</title>
    <style>
        :root {

            --bg-base: #0a071a;
            --glass-bg: rgba(19, 13, 43, 0.65);
            --border-light: rgba(255, 255, 255, 0.08);
            --border-glow: rgba(161, 131, 255, 0.35);
            --purple: #6344f9;
            --purple-glow: #a183ff;
            --purple-accent: #d483ff;
            --green: #00e676;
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


        .success-container {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border: 1px solid var(--border-light);
            padding: 45px 35px;
            border-radius: 24px;
            width: 100%;
            max-width: 490px;
            text-align: center;
            box-shadow:
                0 20px 50px rgba(0, 0, 0, 0.45),
                0 0 60px rgba(99, 68, 249, 0.15),
                0 1px 3px rgba(255, 255, 255, 0.2) inset;

            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: border-color 0.4s, box-shadow 0.4s, transform 0.1s ease-out;
            animation: cardPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
        }

        .success-container:hover {
            border-color: var(--border-glow);
            box-shadow: 0 40px 90px rgba(0, 0, 0, 0.6), 0 0 40px rgba(161, 131, 255, 0.15);
        }


        .success-icon {
            width: 85px;
            height: 85px;
            background: rgba(0, 230, 118, 0.1);
            border: 2px solid var(--green);
            color: var(--green);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            font-weight: bold;
            margin: 0 auto 24px auto;
            box-shadow: 0 0 25px rgba(0, 230, 118, 0.35);
            transform: translateZ(40px);
            animation: pulseGlow 2s infinite alternate ease-in-out;
        }

        h1 {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff 0%, var(--purple-glow) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 25px;
            transform: translateZ(30px);
        }


        .info-box {
            background: rgba(10, 7, 26, 0.5);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 30px;
            text-align: left;
            transform: translateZ(20px);
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.25);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
        }

        .info-row:not(:last-child) {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .info-value {
            font-size: 15px;
            font-weight: 600;
        }

        .tracking-id {
            color: var(--purple-accent);
            font-family: monospace;
            font-size: 16px;
            font-weight: 700;
            text-shadow: 0 0 12px rgba(212, 131, 255, 0.4);
        }


        .btn-dashboard {
            display: block;
            width: 100%;
            background: linear-gradient(135deg, var(--purple) 0%, #4c29e6 100%);
            color: var(--text-main);
            text-decoration: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 5px 20px rgba(99, 68, 249, 0.35);
            transform: translateZ(25px);
        }

        .btn-dashboard:hover {
            filter: brightness(1.2);
            transform: translateY(-2px) translateZ(35px);
            box-shadow: 0 15px 35px rgba(161, 131, 255, 0.5);
        }

        @media (max-width: 480px) {
            .success-container { padding: 35px 20px; }
            h1 { font-size: 20px; }
            .info-row { flex-direction: column; align-items: flex-start; gap: 4px; }
            .info-value { align-self: flex-end; }
            .tracking-id { align-self: flex-end; }
        }

  
        @keyframes cardPop {
            from { opacity: 0; transform: scale(0.9) translateY(30px) translateZ(-100px); }
            to { opacity: 1; transform: scale(1) translateY(0) translateZ(0); }
        }
        @keyframes pulseGlow {
            0% { box-shadow: 0 0 15px rgba(0, 230, 118, 0.2); }
            100% { box-shadow: 0 0 30px rgba(0, 230, 118, 0.5); }
        }
    </style>
</head>
<body>

    <div class="success-container" id="successCard">
        <div class="success-icon">✓</div>

        <h1>Shipment Booked Successfully!</h1>

        <div class="info-box">
            <div class="info-row">
                <span class="info-label">Tracking ID</span>
                <span class="info-value tracking-id">#{{ $shipment->tracking_number ?? $shipment->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Receiver</span>
                <span class="info-value" style="color: var(--purple-glow);">{{ $shipment->receiver_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Amount Paid</span>
                <span class="info-value" style="color: var(--green);">Rs. {{ number_format($shipment->billing_amount, 0) }}</span>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="btn-dashboard">Back to Dashboard</a>
    </div>

    <script>
        const card = document.getElementById('successCard');
        const threshold = 12;

        function handleMove(e) {
            const { clientX, clientY } = e.touches ? e.touches[0] : e;
            const rect = card.getBoundingClientRect();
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
