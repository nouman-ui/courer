<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $sid   = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $this->from  = env('TWILIO_SMS_FROM');

        // Instantiate client if keys exist, otherwise safe fallback to logger
        if ($sid && $token) {
            $this->client = new Client($sid, $token);
        }
    }

    public function sendTrackingAlert($toPhone, $trackingNumber, $status, $recipientName)
    {
        // Customize text depending on the delivery phase
        $messages = [
            'Picked Up'  => "Hello {$recipientName}, your parcel has been registered! Tracking ID: {$trackingNumber}. Track live at: " . url('/track'),
            'In Transit' => "Update! Your courier ({$trackingNumber}) is now out for delivery and moving to your nearest station hub.",
            'Delivered'  => "Success! Your package ({$trackingNumber}) has been safely delivered. Thank you for choosing our service! ✨",
            'Cancelled'  => "Alert: Your shipment order ({$trackingNumber}) has been cancelled.",
        ];

        $body = $messages[$status] ?? "Your shipment status updated to: {$status}. Tracking ID: {$trackingNumber}";

        try {
            if ($this->client) {
                $this->client->messages->create($toPhone, [
                    'from' => $this->from,
                    'body' => $body
                ]);
            } else {
                // Safe logging mode for local testing environment
                Log::info("SMS SIMULATION to [{$toPhone}]: {$body}");
            }
            return true;
        } catch (\Exception $e) {
            Log::error("SMS Gateway Failure: " . $e->getMessage());
            return false;
        }
    }
}
