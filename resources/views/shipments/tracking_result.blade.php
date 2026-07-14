<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tracking Details</title>
    <style>
        :root {

            --bg-base: #0c061a;
            --glass-bg: rgba(22, 11, 42, 0.65);
            --border-light: rgba(240, 180, 255, 0.09);
            --border-glow: rgba(230, 130, 255, 0.25);
            --primary: #6c2df5;
            --primary-bright: #bf55ec;
            --primary-glow: #e0a3ff;
            --magenta-accent: #f035a2;
            --text-main: #fbf9ff;
            --text-muted: #cbbada;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; -webkit-font-smoothing: antialiased; }

        body {
            background-color: var(--bg-base);
            background-image:
                radial-gradient(at 0% 0%, rgba(108, 45, 245, 0.45) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(240, 53, 162, 0.2) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(191, 85, 236, 0.15) 0px, transparent 60%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            perspective: 1200px;
            padding: 30px 20px;
        }

        .tracking-container { width: 100%; max-width: 850px; position: relative; z-index: 1; transform-style: preserve-3d; animation: sheetPop 0.8s cubic-bezier(0.16, 1, 0.3, 1) both; }


        .glass-panel-wrapper {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 45px;
            box-shadow:
                0 15px 45px rgba(0, 0, 0, 0.4),
                0 30px 70px rgba(12, 6, 26, 0.55),
                0 1px 3px rgba(255, 255, 255, 0.15) inset;
            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: border-color 0.4s, box-shadow 0.4s, transform 0.1s ease-out;
        }

        .glass-panel-wrapper:hover {
            border-color: var(--border-glow);
            box-shadow: 0 40px 90px rgba(0, 0, 0, 0.55), 0 0 45px rgba(191, 85, 236, 0.1);
        }

        .action-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; transform: translateZ(20px); }
        .action-header h2 { font-size: 2rem; font-weight: 800; letter-spacing: -0.5px; background: linear-gradient(135deg, #fff 0%, var(--primary-glow) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .action-buttons { display: flex; gap: 12px; }


        .btn-action {
            padding: 11px 18px; font-size: 0.9rem; font-weight: 700; border-radius: 10px;
            cursor: pointer; text-decoration: none; display: inline-flex; align-items: center;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); border: 1px solid rgba(255,255,255,0.08);
        }
        .btn-print { background: rgba(240,180,255,0.06); color: #fff; }
        .btn-print:hover { background: rgba(240,180,255,0.15); transform: translateY(-2px); }
        .btn-download { background: linear-gradient(135deg, var(--primary) 0%, #4d13c4 100%); color: #fff; box-shadow: 0 4px 15px rgba(108, 45, 245, 0.3); }
        .btn-download:hover { filter: brightness(1.15); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(108, 45, 245, 0.45); }

        .alert-danger { background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #ff6b6b; padding: 14px 18px; border-radius: 12px; font-weight: 600; margin-bottom: 20px; }

        .tracking-id-text { color: var(--text-muted); margin-bottom: 35px; transform: translateZ(15px); }
        .tracking-id-text span {
            color: #fff; font-family: monospace; font-size: 1.1rem; font-weight: 700;
            background: rgba(240,180,255,0.08); padding: 4px 12px; border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.05); margin-left: 5px; box-shadow: 0 0 10px rgba(191,85,236,0.1);
        }


        .timeline { display: flex; justify-content: space-between; margin: 40px 0; position: relative; gap: 20px; transform-style: preserve-3d; }

        .step {
            padding: 16px; background: rgba(12, 6, 26, 0.4); color: var(--text-muted);
            border: 1px solid var(--border-light); border-radius: 16px; flex: 1;
            text-align: center; font-weight: 700; font-size: 14px; display: flex;
            align-items: center; justify-content: center; gap: 12px;
            transform: translateZ(25px); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .step-num { background: rgba(240, 180, 255, 0.08); width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; }


        .step.active {
            background: linear-gradient(135deg, rgba(108, 45, 245, 0.35) 0%, rgba(240, 53, 162, 0.12) 100%);
            color: #fff; border-color: var(--primary-bright);
            box-shadow: 0 8px 25px rgba(108, 45, 245, 0.3), 0 0 15px rgba(191, 85, 236, 0.1);
            transform: translateY(-4px) translateZ(35px);
        }
        .step.active .step-num { background: var(--primary-bright); color: #0c061a; font-weight: 800; box-shadow: 0 0 12px var(--primary-bright); }


        .details-card { border: 1px solid var(--border-light); padding: 30px; border-radius: 20px; background: rgba(12, 6, 26, 0.35); transform: translateZ(15px); box-shadow: inset 0 2px 8px rgba(0,0,0,0.3); }

        .detail-row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid rgba(240, 180, 255, 0.04); align-items: center; }
        .detail-row:last-child { border-bottom: none; }
        .detail-row strong { color: var(--text-muted); font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; }
        .detail-row span { font-weight: 600; font-size: 15px; }


        .badge { padding: 6px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; }
        .badge.status-pending { background: rgba(191, 85, 236, 0.15); color: var(--primary-glow); border: 1px solid rgba(191, 85, 236, 0.3); }
        .badge.status-in-transit { background: rgba(108, 45, 245, 0.15); color: var(--primary-bright); border: 1px solid rgba(108, 45, 245, 0.3); }
        .badge.status-delivered { background: rgba(240, 53, 162, 0.15); color: var(--magenta-accent); border: 1px solid rgba(240, 53, 162, 0.3); box-shadow: 0 0 10px rgba(240, 53, 162, 0.1); }

        .btn-back { display: inline-block; margin-top: 30px; text-decoration: none; color: var(--text-muted); font-weight: 600; transition: color 0.2s; transform: translateZ(10px); }
        .btn-back:hover { color: #fff; }

        .print-only { display: none; }


        @media (max-width: 768px) {
            .glass-panel-wrapper { padding: 30px 20px; }
            .timeline { flex-direction: column; gap: 12px; }
            .step { width: 100%; text-align: left; justify-content: flex-start; padding: 14px 20px; }
            .step.active { transform: translateY(0) translateZ(25px); }
            .detail-row { flex-direction: column; align-items: flex-start; gap: 6px; }
        }

        @keyframes sheetPop { from { opacity: 0; transform: translateY(40px) translateZ(-100px); } to { opacity: 1; transform: translateY(0) translateZ(0); } }

        
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            .glass-panel-wrapper { background: none !important; backdrop-filter: none !important; border: none !important; padding: 0 !important; box-shadow: none !important; transform: none !important; }
            .header-print h1 { margin: 0; font-size: 24px; color: #000; }
            .header-print p { margin: 4px 0; color: #444; font-size: 13px; }
            .tracking-id-text span { color: #000 !important; background: none !important; padding: 0 !important; border: none !important; font-weight: bold; }
            .timeline { flex-direction: row !important; gap: 10px !important; }
            .step { background: #f1f5f9 !important; border: 1px solid #cbd5e1 !important; color: #475569 !important; transform: none !important; }
            .step.active { background: #e2e8f0 !important; border: 2px solid #000 !important; color: #000 !important; box-shadow: none !important; }
            .details-card { background: #fff !important; border: 1px solid #000 !important; color: #000 !important; }
            .detail-row { border-bottom: 1px solid #e2e8f0 !important; }
            .badge { border: 1px solid #000 !important; background: transparent !important; color: #000 !important; }
        }
    </style>
</head>
<body>

<div class="tracking-container">
    <div class="glass-panel-wrapper" id="trackingResultCard">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="action-header no-print">
            <h2>Shipment Details</h2>
            <div class="action-buttons">
                <button onclick="window.print()" class="btn-action btn-print">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 8px;">
                        <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                        <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
                    </svg>Print Receipt
                </button>
                @if(Route::has('shipments.waybill'))
                    <a href="{{ route('shipments.waybill', $shipment->id) }}" class="btn-action btn-download">Download Waybill (PDF)</a>
                @endif
            </div>
        </div>

        <div class="print-only header-print">
            <h1>Courier Management System</h1>
            <p>Official Tracking Summary Statement</p>
            <hr style="margin: 15px 0; border: none; border-top: 1px solid #000;">
        </div>

        <p class="tracking-id-text"><strong>Tracking ID:</strong> <span>{{ $shipment->tracking_number }}</span></p>

        <div class="timeline">
            <div class="step {{ in_array($shipment->status, ['Pending', 'In Transit', 'Delivered']) ? 'active' : '' }}">
                <span class="step-num">1</span> Pending
            </div>
            <div class="step {{ in_array($shipment->status, ['In Transit', 'Delivered']) ? 'active' : '' }}">
                <span class="step-num">2</span> In Transit
            </div>
            <div class="step {{ $shipment->status == 'Delivered' ? 'active' : '' }}">
                <span class="step-num">3</span> Delivered
            </div>
        </div>

        <div class="details-card">
            <div class="detail-row">
                <strong>Current Status:</strong>
                <span class="badge status-{{ strtolower(str_replace(' ', '-', $shipment->status)) }}">
                    {{ $shipment->status }}
                </span>
            </div>
            <div class="detail-row">
                <strong>Receiver Name:</strong>
                <span>{{ $shipment->receiver_name }}</span>
            </div>
            <div class="detail-row">
                <strong>Delivery Address:</strong>
                <span>{{ $shipment->receiver_address }}</span>
            </div>
            <div class="detail-row">
                <strong>Courier Type:</strong>
                <span>{{ $shipment->courier_type }}</span>
            </div>
        </div>

        <a href="{{ route('shipments.track_form') }}" class="btn-back no-print">&larr; Track Another Shipment</a>
    </div>
</div>

<script>
    const card = document.getElementById('trackingResultCard');
    const tiltRange = 8;

    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.setProperty('--rx', `${-(y * tiltRange).toFixed(2)}deg`);
        card.style.setProperty('--ry', `${(x * tiltRange).toFixed(2)}deg`);
    });

    card.addEventListener('mouseleave', () => {
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
    });
</script>

</body>
</html>
