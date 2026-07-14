<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier Management System - Book New Courier</title>
    <style>
        :root {

            --bg-base: #090e24;
            --card-bg: rgba(20, 28, 65, 0.45);
            --glass-bg: rgba(15, 23, 54, 0.6);
            --border-light: rgba(255, 255, 255, 0.09);
            --border-glow: rgba(255, 255, 255, 0.22);
            --purple: #6344f9;
            --purple-glow: #a183ff;
            --cyan: #00f2fe;
            --green: #00e676;
            --text-main: #ffffff;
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
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
            perspective: 1200px;
            position: relative;
        }


        body::before, body::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            filter: blur(80px);
            opacity: 0.2;
        }
        body::before {
            background: var(--purple);
            top: 15%;
            left: 65%;
            animation: floatGlowOne 14s infinite alternate ease-in-out;
        }
        body::after {
            background: var(--cyan);
            bottom: 15%;
            left: 5%;
            animation: floatGlowTwo 18s infinite alternate ease-in-out;
        }


        .dashboard-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }


        .sidebar {
            background: rgba(9, 14, 36, 0.55);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border-right: 1px solid var(--border-light);
            padding: 45px 0;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .nav-brand {
            color: var(--text-main);
            font-weight: 800;
            font-size: 17px;
            padding: 0 24px;
            letter-spacing: 1.2px;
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
            background: rgba(255, 255, 255, 0.03);
            padding-left: 28px;
        }

        .nav-item.active {
            color: var(--text-main);
            background: linear-gradient(90deg, rgba(99, 68, 249, 0.18) 0%, transparent 100%);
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
            box-shadow: 0 0 12px var(--purple-glow);
            border-radius: 0 4px 4px 0;
        }


        .main-content {
            padding: 40px 50px;
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
            transform-style: preserve-3d;
            animation: sheetFadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }


        .panel {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            padding: 40px;
            box-shadow:
                0 10px 40px rgba(0, 0, 0, 0.25),
                0 25px 60px rgba(9, 14, 36, 0.4),
                0 0 50px rgba(99, 68, 249, 0.05),
                0 1px 3px rgba(255, 255, 255, 0.2) inset;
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
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.06) 0%, transparent 50%);
            pointer-events: none;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }


        .panel:hover {
            border-color: var(--border-glow);
            box-shadow:
                0 35px 80px rgba(0, 0, 0, 0.45),
                0 0 40px rgba(0, 242, 254, 0.08),
                0 1px 4px rgba(255, 255, 255, 0.3) inset;
            transform: translateY(-6px) translateZ(30px) rotateX(2deg) rotateY(-0.5deg);
        }

        .panel:hover::before {
            transform: translate(30px, 30px);
        }


        .form-section-title {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 35px 0 22px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-light);
            position: relative;
        }

        .form-section-title::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 40px;
            height: 1px;
            background: currentColor;
            transition: width 0.4s ease;
        }

        .panel:hover .form-section-title::after {
            width: 95px;
        }

        .form-section-title:first-of-type {
            margin-top: 0;
        }


        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            transform-style: preserve-3d;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: span 2;
        }

        label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }


        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 14px 18px;
            background: rgba(9, 14, 36, 0.5);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 15px;
            outline: none;
            box-sizing: border-box;
            transition:
                border-color 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                background-color 0.3s ease,
                box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        select optgroup, select option {
            background-color: #0e1433;
            color: var(--text-main);
        }


        input:focus, select:focus {
            border-color: var(--purple-glow);
            background: rgba(9, 14, 36, 0.8);
            box-shadow:
                0 0 25px rgba(161, 131, 255, 0.22),
                0 4px 12px rgba(0, 0, 0, 0.3);
            transform: scale(1.015) translateZ(15px);
        }


        .billing-box {
            background: linear-gradient(135deg, rgba(99, 68, 249, 0.12) 0%, rgba(0, 242, 254, 0.04) 100%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            padding: 26px;
            border-radius: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 40px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
            transform: translateZ(20px);
            transition: border-color 0.3s ease;
        }

        .panel:hover .billing-box {
            border-color: rgba(255, 255, 255, 0.22);
        }


        .btn-primary {
            background: linear-gradient(135deg, var(--purple) 0%, #4c29e6 100%);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 16px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            width: 100%;
            box-shadow: 0 6px 24px rgba(99, 68, 249, 0.3);
            transform: translateZ(0px);
            margin-top: 30px;
        }

        .btn-primary:hover {
            filter: brightness(1.2);
            transform: translateY(-3px) translateZ(25px);
            box-shadow: 0 20px 40px rgba(161, 131, 255, 0.45);
            letter-spacing: 1.2px;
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
                margin-bottom: 0;
            }
            .nav-item.active::before {
                display: none;
            }
            .nav-item.active {
                background: rgba(99, 68, 249, 0.18);
            }
            .main-content {
                padding: 30px 20px;
            }
        }

        @media (max-width: 576px) {
            .form-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }
            .form-group.full {
                grid-column: span 1;
            }
            .panel {
                padding: 30px 20px;
            }
            .billing-box {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            #billing_amount {
                text-align: left !important;
                width: 100% !important;
            }
        }


        @keyframes floatGlowOne {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-50px, 30px) scale(1.12); }
        }

        @keyframes floatGlowTwo {
            0% { transform: translate(0, 0) scale(1.15); }
            100% { transform: translate(60px, -40px) scale(0.95); }
        }


        @keyframes sheetFadeIn {
            from {
                opacity: 0;
                transform: translateY(40px) translateZ(-100px) rotateX(-3deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) translateZ(0) rotateX(0deg);
            }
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
                    <a href="{{ route('shipments.create') }}" class="nav-item active">New Courier</a>
                </div>
            </div>
        </aside>


        <main class="main-content">
            <div class="panel">
                <form action="{{ route('shipments.store') }}" method="POST" style="transform-style: preserve-3d;">
                    @csrf


                    <div class="form-section-title" style="color: var(--cyan);">Sender Information</div>
                    <div class="form-grid">
                        <div class="form-group"><label>Name</label><input type="text" name="sender_name" required placeholder="Sender Full Name"></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="sender_phone" required placeholder="e.g., +923001234567"></div>
                        <div class="form-group full"><label>Address</label><input type="text" name="sender_address" required placeholder="Complete Pickup Address"></div>
                    </div>


                    <div class="form-section-title" style="color: var(--purple-glow);">Receiver Information</div>
                    <div class="form-grid">
                        <div class="form-group"><label>Name</label><input type="text" name="receiver_name" required placeholder="Receiver Full Name"></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="receiver_phone" required placeholder="e.g., +923121234567"></div>
                        <div class="form-group full"><label>Address</label><input type="text" name="receiver_address" required placeholder="Complete Drop-off Address"></div>
                    </div>


                    <div class="form-section-title" style="color: var(--green);">Logistics & Billing (PKR)</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Destination Hub</label>
                            <select name="branch_id" required>
                                @foreach($branches->groupBy('city') as $city => $cityBranches)
                                    <optgroup label="{{ strtoupper($city) }}">
                                        @foreach($cityBranches as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Service Type</label>
                            <select name="courier_type" id="courier_type" required>
                                <option value="Standard">Standard (500/kg)</option>
                                <option value="Express">Express (1200/kg)</option>
                                <option value="Eco">Eco (300/kg)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Delivery Window</label>
                            <select name="delivery_time" id="delivery_time" required>
                                <option value="Regular">Regular</option>
                                <option value="Morning">Morning (+500)</option>
                                <option value="Night">Late Night (+800)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" step="0.1" name="weight" id="weight" required placeholder="0.0">
                        </div>
                    </div>


                    <div class="billing-box">
                        <span style="font-size: 13px; font-weight: 700; color: var(--text-muted); letter-spacing: 0.8px;">TOTAL BILLING COST (PKR)</span>
                        <input type="number" name="billing_amount" id="billing_amount" readonly style="background:none; border:none; color:var(--green); font-size:32px; font-weight:900; width:180px; text-align:right; padding:0; transform:none; box-shadow:none;">
                    </div>

                    <button type="submit" class="btn-primary">Generate Waybill</button>
                </form>
            </div>
        </main>
    </div>

   
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeIn = document.getElementById('courier_type'),
                  timeIn = document.getElementById('delivery_time'),
                  weightIn = document.getElementById('weight'),
                  billIn = document.getElementById('billing_amount');

            const rates = { 'Standard': 500, 'Express': 1200, 'Eco': 300 },
                  premiums = { 'Regular': 0, 'Morning': 500, 'Night': 800 };

            function calc() {
                const w = parseFloat(weightIn.value) || 0;
                billIn.value = w > 0 ? (rates[typeIn.value] * w + premiums[timeIn.value]).toFixed(0) : 0;
            }
            [typeIn, timeIn, weightIn].forEach(el => el.addEventListener('input', calc));
        });
    </script>
</body>
</html>
