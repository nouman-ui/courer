<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{


    public function downloadWaybill($id)
    {
        $shipment = Shipment::findOrFail($id);


        $trackingUrl = route('public.track.search', ['tracking_number' => $shipment->tracking_number]);
        $qrCode = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate($trackingUrl));


        $pdf = Pdf::loadView('shipments.waybill', compact('shipment', 'qrCode'));

        return $pdf->download('Waybill-' . $shipment->tracking_number . '.pdf');
    }

    public function track(Request $request)
    {
       
        $trackingNumber = $request->query('tracking_number') ?? $request->tracking_number;

        $shipment = Shipment::where('tracking_number', $trackingNumber)->first();

        if (!$shipment) {
            return back()->with('error', 'Shipment not found!');
        }

        return view('shipments.tracking_result', compact('shipment'));
    }
}
