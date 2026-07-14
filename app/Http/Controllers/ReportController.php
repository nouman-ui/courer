<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function download(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $city = $request->input('city');


        $query = Shipment::query();

        if (!empty($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if (!empty($city)) {
            $query->where('receiver_address', 'like', "%{$city}%");
        }

        $shipments = $query->get();

        
        $fileName = 'shipments_report_' . date('Y-m-d') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"        => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tracking Number', 'Sender Name', 'Sender Phone', 'Receiver Name', 'Receiver Address', 'Courier Type', 'Weight (kg)', 'Billing Amount', 'Status', 'Date'];

        $callback = function() use($shipments, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($shipments as $shipment) {
                fputcsv($file, [
                    $shipment->tracking_number,
                    $shipment->sender_name,
                    $shipment->sender_phone,
                    $shipment->receiver_name,
                    $shipment->receiver_address,
                    $shipment->courier_type,
                    $shipment->weight,
                    $shipment->billing_amount,
                    $shipment->status,
                    $shipment->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
