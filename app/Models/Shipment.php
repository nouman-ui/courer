<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
protected $fillable = [
    'tracking_number', 'sender_name', 'sender_phone', 'sender_address',
    'receiver_name', 'receiver_phone', 'receiver_address',
    'branch_id', 'courier_type', 'delivery_time', 'weight', 'billing_amount', 'status'
];

 protected static function boot() {
    parent::boot();
    static::creating(function ($shipment) {
        
        $shipment->tracking_number = 'SHIP-' . date('Y') . '-' . str_pad(Shipment::count() + 1, 4, '0', STR_PAD_LEFT);
    });
}
}
