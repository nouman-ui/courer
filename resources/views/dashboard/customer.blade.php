<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal</title>
    <style>
        :root {
            --bg-dark: #090d22;
            --card-bg: #111634;
            --border-light: rgba(255, 255, 255, 0.08);
            --purple: #6344f9;
            --purple-glow: #a183ff;
            --cyan: #00f2fe;
            --green: #05c46b;
            --orange: #ff9f43;
            --red: #ff5e57;
            --text-main: #ffffff;
            --text-muted: #8fa0dd;
        }

        body { background-color: var(--bg-dark); color: var(--text-main); font-family: 'Segoe UI', sans-serif; margin: 0; }

        
        .dashboard-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--card-bg); border-right: 1px solid var(--border-light); padding: 20px 0; display: flex; flex-direction: column; }
        .main-content { flex: 1; padding: 40px; overflow-x: hidden; }

        .brand { color: var(--cyan); font-weight: 700; font-size: 18px; padding-left: 20px; margin-bottom: 20px; }
        .nav-item { display: block; padding: 12px 20px; color: var(--text-muted); text-decoration: none; transition: 0.2s; }
        .nav-item.active { color: var(--text-main); border-left: 4px solid var(--purple-glow); background: rgba(255, 255, 255, 0.05); }


        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .metric-card { background: var(--card-bg); border: 1px solid var(--border-light); padding: 20px; border-radius: 12px; }
        .metric-title { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 5px; }
        .metric-value { font-size: 24px; font-weight: 700; display: block; }


        .panel { background: var(--card-bg); border: 1px solid var(--border-light); border-radius: 12px; padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th { padding: 12px; color: var(--text-muted); border-bottom: 1px solid var(--border-light); text-align: left; }
        td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.05); }

        /* Helpers */
        .btn-primary { background: var(--purple); color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; }
        .logout-btn { background: none; border: none; color: var(--red); padding: 10px 20px; cursor: pointer; font-weight: 600; text-align: left; width: 100%; }


        @media(max-width: 992px) {
            .dashboard-layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid var(--border-light); }
        }
        @media(max-width: 768px) {
            .main-content { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <aside class="sidebar">
            <div>
                <div class="brand">MY PARCELS</div>
                <nav>
                    <a href="{{ route('dashboard') }}" class="nav-item active">My Shipments</a>
                    <a href="{{ route('shipments.track_form') }}" class="nav-item">Track Courier</a>
                </nav>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Log out</button>
            </form>
        </aside>

        <main class="main-content">
            <header style="margin-bottom: 35px;">
                <h1>Welcome, {{ auth()->user()->name }}</h1>
                <p style="color: var(--text-muted);">View status updates for items sent or inbound.</p>
            </header>

            <section class="metrics-grid">
                <div class="metric-card"><span class="metric-title">Couriers Sent</span><span class="metric-value" style="color: var(--purple-glow);">{{ $metrics['total_sent'] }}</span></div>
                <div class="metric-card"><span class="metric-title">Inbound Deliveries</span><span class="metric-value" style="color: var(--cyan);">{{ $metrics['awaiting_recv'] }}</span></div>
                <div class="metric-card"><span class="metric-title">Completed Orders</span><span class="metric-value" style="color: var(--green);">{{ $metrics['delivered'] }}</span></div>
            </section>

            <div class="panel">
                <h3>Your Shipment Activity History</h3>
                <table>
                    <thead>
                        <tr><th>Tracking ID</th><th>Recipient/Sender</th><th>Destination</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                            <tr>
                                <td style="color: var(--cyan); font-weight: 600;">{{ $shipment->tracking_number }}</td>
                                <td>{{ $shipment->receiver_name }}</td>
                                <td style="color: var(--text-muted);">{{ $shipment->branch->city ?? 'N/A' }}</td>
                                <td>
                                    <span style="font-weight: 600; color: {{ $shipment->status == 'Delivered' ? 'var(--green)' : ($shipment->status == 'In Transit' ? 'var(--cyan)' : 'var(--orange)') }}">
                                        {{ $shipment->status }}
                                    </span>
                                </td>
                                <td><a href="{{ route('shipments.updateStatus', ['tracking_number' => $shipment->tracking_number]) }}" class="btn-primary">Live View 👁️</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No shipping operations found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
