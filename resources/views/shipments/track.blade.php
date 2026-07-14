<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Courier Consignment</title>

    <style>
      
        :root { --purple-glow: #a855f7; --text-muted: #9ca3af; --green: #10b981; --panel-bg: #16171d; }
        .dashboard-layout { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        .sidebar { background: #0f1014; padding: 30px 20px; border-right: 1px solid #222; }
        .nav-item { display: block; padding: 12px 15px; color: var(--text-muted); text-decoration: none; border-radius: 8px; margin-bottom: 8px; font-size: 14px; }
        .nav-item.active { background: rgba(168, 85, 247, 0.1); color: var(--purple-glow); border-left: 3px solid var(--purple-glow); }
        .main-content { padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .panel { background: var(--panel-bg); border: 1px solid #222; border-radius: 12px; padding: 30px; width: 100%; max-width: 600px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .form-group label { display: block; margin-bottom: 8px; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; }
        .form-group input { width: 100%; padding: 14px; border-radius: 8px; border: 1px solid #333; background: #1c1d24; color: white; font-size: 14px; box-sizing: border-box; }
        .btn-primary { background: var(--purple-glow); color: white; border: none; padding: 14px 28px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 14px; }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div style="color: var(--purple-glow); font-weight: 700; font-size: 18px; padding-left: 20px;">COURIER SYSTEM</div>
            <div class="nav-links" style="margin-top: 30px;">
                <a href="{{ route('dashboard') }}" class="nav-item">Dashboard</a>
                <a href="{{ route('shipments.create') }}" class="nav-item">New Courier</a>
                <a href="{{ route('shipments.track_form') }}" class="nav-item active">Track Shipment</a>
            </div>
        </aside>

        <main class="main-content">
            <header style="margin-bottom: 30px; text-align: center;">
                <h1 style="font-size: 26px; font-weight: 700; margin-bottom: 10px;">Live Consignment Tracker</h1>
                <p style="font-size: 13px; color: var(--text-muted);">Instant operational tracking updates</p>
            </header>

            <div class="panel">
                <form action="{{ route('shipments.track_status') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
                    <div class="form-group" style="flex: 1; margin-bottom: 0;">
                        <label>Enter Consignment Code</label>
                        <input type="text" name="tracking_number" required placeholder="e.g., SHIP-2026-0001" value="{{ request('tracking_number') }}">
                    </div>
                    <button type="submit" class="btn-primary">Track</button>
                </form>
            </div>

            @if(isset($shipment))
                <div class="panel" style="margin-top: 30px; border: 1px solid var(--purple-glow);">
                    <div style="text-align: center; margin-bottom: 25px;">
                        <h3 style="color: var(--purple-glow); margin: 0;">Shipment Status</h3>
                        <p style="font-size: 20px; font-weight: 800; margin: 10px 0;">{{ $shipment->tracking_number }}</p>
                        <div style="display: inline-block; padding: 6px 15px; border-radius: 20px; background: rgba(16, 185, 129, 0.1); color: var(--green); font-weight: bold; font-size: 14px;">
                            {{ $shipment->status ?? 'In Transit' }}
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: left; font-size: 14px;">
                        <div>
                            <p style="color: var(--text-muted); margin: 0; font-size: 11px; text-transform: uppercase;">From</p>
                            <p style="margin: 5px 0 15px 0;">{{ $shipment->sender_name }}</p>
                        </div>
                        <div>
                            <p style="color: var(--text-muted); margin: 0; font-size: 11px; text-transform: uppercase;">To</p>
                            <p style="margin: 5px 0 15px 0;">{{ $shipment->receiver_name }}</p>
                        </div>
                        <div style="grid-column: span 2;">
                            <p style="color: var(--text-muted); margin: 0; font-size: 11px; text-transform: uppercase;">Destination</p>
                            <p style="margin: 5px 0 0 0;">{{ $shipment->receiver_address }}</p>
                        </div>
                    </div>
                </div>
            @elseif(request()->has('tracking_number'))
                <div class="panel" style="margin-top: 30px; text-align: center; border-color: #ef4444;">
                    <p style="color: #ef4444; margin: 0;">Shipment not found with this tracking ID.</p>
                </div>
            @endif
        </main>
    </div>
</body>
</html>
