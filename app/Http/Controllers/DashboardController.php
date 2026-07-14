<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

      
        if ($user->role === 'customer') {
            $metrics = [
                'total_sent'   => Shipment::where('sender_id', $user->id)->count(),
                'awaiting_recv'=> Shipment::where('receiver_phone', $user->phone)->where('status', '!=', 'Delivered')->count(),
                'delivered'    => Shipment::where('sender_id', $user->id)->where('status', 'Delivered')->count(),
            ];

            $shipments = Shipment::where('sender_id', $user->id)
                                 ->orWhere('receiver_phone', $user->phone)
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(15)
                                 ->withQueryString();

            return view('dashboard.customer', compact('metrics', 'shipments'));
        }


        if ($user->role === 'agent') {
            $branchId = $user->branch_id;
            $branches = DB::table('branches')->get();

            $metrics = [
                'total'     => Shipment::where('branch_id', $branchId)->count(),
                'transit'   => Shipment::where('branch_id', $branchId)->where('status', 'In Transit')->count(),
                'delivered' => Shipment::where('branch_id', $branchId)->where('status', 'Delivered')->count(),
                'pending'   => Shipment::where('branch_id', $branchId)->where('status', 'Picked Up')->count(),
                'cancelled' => Shipment::where('branch_id', $branchId)->where('status', 'Cancelled')->count(),
                'revenue'   => Shipment::where('branch_id', $branchId)->where('status', 'Delivered')->sum('billing_amount'),
            ];

            $shipments = Shipment::where('branch_id', $branchId)
                                 ->latest()
                                 ->paginate(15)
                                 ->withQueryString();

            return view('dashboard.agent', compact('metrics', 'shipments', 'branches'));
        }


        $branches = DB::table('branches')->get();
        $metrics = [
            'total'     => Shipment::count(),
            'transit'   => Shipment::where('status', 'In Transit')->count(),
            'delivered' => Shipment::where('status', 'Delivered')->count(),
            'pending'   => Shipment::where('status', 'Picked Up')->count(),
            'cancelled' => Shipment::where('status', 'Cancelled')->count(),
            'revenue'   => Shipment::where('status', 'Delivered')->sum('billing_amount'),
        ];

        $shipments = Shipment::latest()
                             ->paginate(15)
                             ->withQueryString();

        return view('dashboard.index', compact('metrics', 'shipments', 'branches'));
    }
}
