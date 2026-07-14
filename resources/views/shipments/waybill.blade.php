<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #33334d;
            background-color: #fff;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #6344f9;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #6344f9;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 16px;
            color: #555;
            margin: 0;
        }
        .tracking-highlight {
            color: #a183ff;
            font-family: monospace;
            font-weight: bold;
            font-size: 18px;
        }
        .grid-container {
            display: table;
            width: 100%;
            border-collapse: separate;
            border-spacing: 15px 0;
            margin-left: -15px;
            margin-right: -15px;
        }
        .grid-row { display: table-row; }
        .grid-cell {
            display: table-cell;
            border: 1px solid #e1dbff;
            background-color: #f9f8ff;
            padding: 20px;
            vertical-align: top;
            width: 50%;
            border-radius: 12px;
        }
        .grid-cell h3 {
            color: #6344f9;
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e1dbff;
            padding-bottom: 6px;
        }
        .grid-cell p {
            line-height: 1.5;
            font-size: 14px;
            margin: 0;
        }
        .details-box {
            margin-top: 20px;
            border: 1px solid #6344f9;
            background-color: #fdfcff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(99, 68, 249, 0.04);
        }
        .details-table td {
            vertical-align: middle;
        }
        .details-box p {
            font-size: 14px;
            margin: 6px 0;
        }
        .amount-highlight {
            color: #6344f9;
            font-size: 16px;
        }
        .qr-section {
            text-align: right;
        }
        .qr-section img {
            border: 1px solid #e1dbff;
            padding: 5px;
            background: #fff;
            border-radius: 8px;
        }
        .qr-text {
            font-size: 11px;
            font-weight: 600;
            margin-top: 8px;
            color: #a183ff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>WAYBILL RECEIPT</h1>
        <p><strong>Tracking ID:</strong> <span class="tracking-highlight">{{ $shipment->tracking_number }}</span></p>
    </div>

    <div class="grid-container">
        <div class="grid-row">
            <div class="grid-cell">
                <h3>Sender Information</h3>
                <p><strong>{{ $shipment->sender_name }}</strong><br>Phone: {{ $shipment->sender_phone }}<br>{{ $shipment->sender_address }}</p>
            </div>
            <div class="grid-cell">
                <h3>Receiver Information</h3>
                <p><strong>{{ $shipment->receiver_name }}</strong><br>Phone: {{ $shipment->receiver_phone }}<br>{{ $shipment->receiver_address }}</p>
            </div>
        </div>
    </div>

    <div class="details-box">
        <table width="100%" class="details-table">
            <tr>
                <td>
                    <p><strong>Courier Type:</strong> {{ $shipment->courier_type }}</p>
                    <p><strong>Weight:</strong> {{ $shipment->weight }} kg</p>
                    <p><strong>Amount:</strong> <strong class="amount-highlight">PKR {{ number_format($shipment->billing_amount) }}</strong></p>
                </td>
                <td class="qr-section">
                    @if(isset($qrCode))
                        <img src="data:image/svg+xml;base64,{{ $qrCode }}" width="100" height="100">
                    @endif
                    <p class="qr-text">Scan to Track</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
