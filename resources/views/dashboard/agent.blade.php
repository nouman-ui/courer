<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Station Deck</title>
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


        .sidebar { width: 260px; background: var(--card-bg); border-right: 1px solid var(--border-light); display: flex; flex-direction: column; justify-content: space-between; padding: 20px 0; }
        .brand { color: var(--purple-glow); font-weight: 700; font-size: 18px; padding: 0 20px 20px; }
        .nav-item { display: block; padding: 12px 20px; color: var(--text-muted); text-decoration: none; transition: 0.2s; }
        .nav-item.active { color: var(--text-main); background: rgba(255, 255, 255, 0.05); border-left: 4px solid var(--purple-glow); }
        .logout-btn { background: none; border: none; color: var(--red); padding: 10px 20px; cursor: pointer; font-weight: 600; width: 100%; text-align: left; }


        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .panel { background: var(--card-bg); border: 1px solid var(--border-light); border-radius: 12px; padding: 20px; margin-bottom: 24px; }


        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .metric-card { background: var(--card-bg); border: 1px solid var(--border-light); padding: 20px; border-radius: 12px; }
        .metric-title { display: block; font-size: 12px; color: var(--text-muted); margin-bottom: 5px; }
        .metric-value { font-size: 24px; font-weight: 700; }


        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; color: var(--text-muted); border-bottom: 1px solid var(--border-light); }
        td { padding: 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .btn-primary { background: var(--purple); color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; }
        .btn-primary:hover { background: var(--purple-glow); }
        input, select { background: var(--bg-dark); border: 1px solid var(--border-light); color: white; padding: 8px 12px; border-radius: 6px; width: 100%; }


        .text-purple { color: var(--purple-glow); }
        .text-cyan { color: var(--cyan); }
        .text-green { color: var(--green); }
        .text-orange { color: var(--orange); }



    @media (max-width: 768px) {
        .dashboard-layout { flex-direction: column; }
        .sidebar { width: 100%; height: auto; border-right: none; border-bottom: 1px solid var(--border-light); padding: 10px; }
        .main-content { padding: 20px; }
        .metrics-grid { grid-template-columns: 1fr; }


        .panel { overflow-x: auto; }
        table { font-size: 12px; }
        td, th { padding: 8px; }
    }


    @media (max-width: 320px) {
        .brand { font-size: 14px; }
        .btn-primary { padding: 6px 10px; }
        .metric-value { font-size: 18px; }
    }


    @media (min-width: 1440px) {
        .main-content { max-width: 1200px; margin: 0 auto; }
    }
    </style>
</head>
<body>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div>
            <div class="brand">COURIER SYSTEM</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('shipments.track_form') }}" class="nav-item {{ request()->routeIs('shipments.track_form') ? 'active' : '' }}">Track Shipment</a>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Log out</button>
        </form>
    </aside>

    <main class="main-content">
        <header style="margin-bottom: 35px;">
            <h1>Station Logistics</h1>
            <p style="color: var(--text-muted);">Active Hub Agent: {{ auth()->user()->name }}</p>
        </header>

        <section class="metrics-grid">
            <div class="metric-card">
                <span class="metric-title">Hub Total</span>
                <span class="metric-value text-purple">{{ number_format($metrics['total']) }}</span>
            </div>
            <div class="metric-card">
                <span class="metric-title">In Transit</span>
                <span class="metric-value text-cyan">{{ number_format($metrics['transit']) }}</span>
            </div>
            <div class="metric-card">
                <span class="metric-title">Delivered</span>
                <span class="metric-value text-green">{{ number_format($metrics['delivered']) }}</span>
            </div>
            <div class="metric-card">
                <span class="metric-title">Pending</span>
                <span class="metric-value text-orange">{{ number_format($metrics['pending']) }}</span>
            </div>
        </section>

        <div class="panel">
            <table>
                <thead>
                    <tr><th>Tracking ID</th><th>Recipient</th><th>Details</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($shipments as $shipment)
                    <tr>
                        <td class="text-cyan"><strong>{{ $shipment->tracking_number }}</strong></td>
                        <td>{{ $shipment->receiver_name }}</td>
                        <td>${{ number_format($shipment->billing_amount, 2) }}</td>
                        <td>
                            <form action="{{ route('shipments.updateStatus', $shipment->id) }}" method="POST" style="display: flex; gap: 8px;">
                                @csrf @method('PATCH')
                                <select name="status">
                                    <option value="Picked Up" {{ $shipment->status === 'Picked Up' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="In Transit" {{ $shipment->status === 'In Transit' ? 'selected' : '' }}>In Transit</option>
                                    <option value="Delivered" {{ $shipment->status === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                </select>
                                <button type="submit" class="btn-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center;">No allocations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
