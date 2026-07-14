<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Shipment</title>
    <style>
        :root {

            --bg-base: #090e24;
            --glass-bg: rgba(15, 23, 54, 0.6);
            --border-light: rgba(255, 255, 255, 0.09);
            --border-glow: rgba(255, 255, 255, 0.22);
            --primary: #6344f9;
            --primary-glow: #a183ff;
            --cyan: #00f2fe;
            --text: #f8fafc;
            --text-muted: #a3b3e0;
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
                radial-gradient(at 0% 0%, rgba(31, 38, 135, 0.55) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 68, 249, 0.25) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(0, 242, 254, 0.15) 0px, transparent 60%),
                radial-gradient(at 100% 100%, rgba(20, 28, 65, 1) 0px, transparent 100%);
            background-attachment: fixed;
            color: var(--text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;

            perspective: 1200px;
            position: relative;
            padding: 20px;
        }


        body::before, body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(90px);
            opacity: 0.25;
        }
        body::before {
            background: var(--primary);
            top: 20%;
            left: 25%;
            animation: floatGlowOne 12s infinite alternate ease-in-out;
        }
        body::after {
            background: var(--cyan);
            bottom: 20%;
            right: 25%;
            animation: floatGlowTwo 15s infinite alternate ease-in-out;
        }


        .track-container {
            width: 100%;
            max-width: 520px;
            position: relative;
            z-index: 1;
            transform-style: preserve-3d;
        }


        .track-card {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 45px 40px;

            box-shadow:
                0 15px 45px rgba(0, 0, 0, 0.3),
                0 30px 70px rgba(9, 14, 36, 0.5),
                0 0 50px rgba(99, 68, 249, 0.05),
                0 1px 3px rgba(255, 255, 255, 0.2) inset;
            position: relative;
            overflow: hidden;


            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateZ(0px);
            transition:
                border-color 0.4s ease,
                box-shadow 0.4s ease,
                transform 0.1s ease-out;


            animation: cardEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }


        .track-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .track-card:hover {
            border-color: var(--border-glow);
            box-shadow:
                0 40px 90px rgba(0, 0, 0, 0.5),
                0 0 45px rgba(0, 242, 254, 0.1),
                0 1px 4px rgba(255, 255, 255, 0.3) inset;
        }

        .track-card h2 {
            margin-top: 0;
            font-size: 2rem;
            text-align: center;
            letter-spacing: -0.5px;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, var(--primary-glow) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transform: translateZ(35px);
            margin-bottom: 10px;
        }

        .track-card p {
            color: var(--text-muted);
            text-align: center;
            font-size: 0.95rem;
            margin-bottom: 35px;
            line-height: 1.5;
            transform: translateZ(25px);
        }

        form {
            transform-style: preserve-3d;
        }


        .form-group {
            position: relative;
            margin-bottom: 25px;
            transform: translateZ(20px);
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(9, 14, 36, 0.5);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            color: var(--text);
            font-size: 1rem;
            box-sizing: border-box;
            outline: none;
            transition:
                border-color 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                background-color 0.3s ease,
                box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }


        .form-group input:focus {
            border-color: var(--primary-glow);
            background: rgba(9, 14, 36, 0.8);
            box-shadow:
                0 0 25px rgba(161, 131, 255, 0.2),
                0 4px 12px rgba(0, 0, 0, 0.3);
            transform: scale(1.02) translateZ(10px);
        }


        .btn-track {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary) 0%, #4c29e6 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 6px 24px rgba(99, 68, 249, 0.3);
            transform: translateZ(15px);
        }

        .btn-track:hover {
            filter: brightness(1.2);
            transform: translateY(-3px) translateZ(30px);
            box-shadow: 0 20px 40px rgba(161, 131, 255, 0.45);
            letter-spacing: 1.2px;
        }

        .btn-track:active {
            transform: translateY(-1px) translateZ(10px) scale(0.98);
        }

        .error-message {
            color: #ff4a4a;
            font-size: 0.85rem;
            margin-top: 8px;
            padding-left: 5px;
            animation: shake 0.4s linear;
        }


        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            .track-card {
                padding: 35px 24px;
                border-radius: 20px;
            }
            .track-card h2 {
                font-size: 1.7rem;
            }
            .track-card p {
                font-size: 0.9rem;
                margin-bottom: 25px;
            }
            .form-group input, .btn-track {
                padding: 14px 16px;
                font-size: 0.95rem;
            }
        }


        @keyframes floatGlowOne {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-40px, 40px) scale(1.15); }
        }

        @keyframes floatGlowTwo {
            0% { transform: translate(0, 0) scale(1.2); }
            100% { transform: translate(40px, -40px) scale(0.9); }
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(50px) translateZ(-150px) rotateX(-5deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) translateZ(0) rotateX(0deg);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }
    </style>
</head>
<body>

<div class="track-container">
    <div class="track-card" id="tiltCard">
        <h2>Courier Tracking</h2>
        <p>Enter your tracking number below to see real-time updates.</p>

        <form action="{{ route('shipments.track') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="tracking_number" placeholder="e.g., TRK-102938" value="{{ old('tracking_number') }}" required autocomplete="off">
                @error('tracking_number')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-track">Track Shipment</button>
        </form>
    </div>
</div>


<script>
    const card = document.getElementById('tiltCard');
    const threshold = 15;

    function handleMove(e) {
        const { clientX, clientY } = e.touches ? e.touches[0] : e;
        const rect = card.getBoundingClientRect();


        const x = (clientX - rect.left) / rect.width - 0.5;
        const y = (clientY - rect.top) / rect.height - 0.5;


        const rx = -(y * threshold).toFixed(2);
        const ry = (x * threshold).toFixed(2);

        card.style.setProperty('--rx', `${rx}deg`);
        card.style.setProperty('--ry', `${ry}deg`);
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
