<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Services\SmsService;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ShipmentController extends Controller
{
    // 1. SHOW CREATE FORM
    public function create()
    {
        $branches = Branch::all();
        return view('shipments.create', compact('branches'));
    }

    // 2. STORE NEW SHIPMENT
    public function store(Request $request)
    {
        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:20',
            'sender_address' => 'required|string|max:500',
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:20',
            'receiver_address' => 'required|string|max:500',
            'branch_id' => 'required|exists:branches,id',
            'courier_type' => 'required|in:Standard,Express,Eco',
            'delivery_time' => 'required|in:Regular,Morning,Night',
            'weight' => 'required|numeric|min:0.1',
        ]);

        $rates = ['Standard' => 500, 'Express' => 1200, 'Eco' => 300];
        $premiums = ['Regular' => 0, 'Morning' => 500, 'Night' => 800];

        $total = ($rates[$request->courier_type] * $request->weight) + $premiums[$request->delivery_time];

        // Pass a structural placeholder; the Shipment model's boot event overrides this automatically
        $shipment = Shipment::create([
            'tracking_number' => 'PENDING',
            'sender_name' => $request->sender_name,
            'sender_phone' => $request->sender_phone,
            'sender_address' => $request->sender_address,
            'receiver_name' => $request->receiver_name,
            'receiver_phone' => $request->receiver_phone,
            'receiver_address' => $request->receiver_address,
            'branch_id' => $request->branch_id,
            'courier_type' => $request->courier_type,
            'delivery_time' => $request->delivery_time,
            'weight' => $request->weight,
            'billing_amount' => $total,
            'status' => 'Pending',
        ]);

        return redirect()->route('shipments.show', ['id' => $shipment->id])
                         ->with('success', 'Shipment booked successfully with Tracking ID: ' . $shipment->tracking_number);
    }

    // 3. SHOW SINGLE SHIPMENT DETAILS
    public function show($id)
    {
        $shipment = Shipment::findOrFail($id);
        return view('shipments.show', compact('shipment'));
    }

    // 4. UPDATE STATUS
    public function updateStatus(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);
        $shipment->update(['status' => $request->status]);

        return back()->with('success', 'Shipment status updated to ' . $request->status);
    }

    // 5. PROCESS TRACKING DETAILS
    public function track(Request $request)
    {
        $request->validate(['tracking_number' => 'required']);

        $shipment = Shipment::where('tracking_number', $request->tracking_number)->first();

        if (!$shipment) {
            return back()->with('error', 'Shipment not found!');
        }

        return view('shipments.tracking_result', compact('shipment'));
    }

    // 6. SHOW TRACKING SEARCH FORM
    public function trackForm()
    {
        return view('shipments.track_form');
    }

    // 7. ROUTE ALIAS FOR TRACK STATUS
    public function trackStatus(Request $request)
    {
        return $this->track($request);
    }

    // 8. GENERATE & DOWNLOAD WAYBILL PDF
    public function downloadWaybill($id)
    {
        $shipment = Shipment::findOrFail($id);

        $pdf = Pdf::loadView('shipments.waybill', compact('shipment'));

        return $pdf->download('Waybill-' . $shipment->tracking_number . '.pdf');
    }
}
