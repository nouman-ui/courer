<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::create([
            'name' => 'Admin Operator',
            'username' => 'admin',
            'email' => 'admin@courier.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        // 2. Create System Branches
        $branch = Branch::create([
            'name' => 'Karachi Central Hub',
            'city' => 'Karachi',
            'code' => 'KHI-01'
        ]);

        Branch::create([
            'name' => 'Lahore Hub',
            'city' => 'Lahore',
            'code' => 'LHR-02'
        ]);

        // 3. Create Sample Shipment tracking entry data record
        Shipment::create([
            'tracking_number' => 'PK-7865',
            'sender_name' => 'John Doe',
            'sender_phone' => '03001234567',
            'sender_address' => 'Clifton, Karachi',
            'receiver_name' => 'Jane Smith',
            'receiver_phone' => '03217654321',
            'receiver_address' => 'Gulberg, Lahore',
            'branch_id' => $branch->id,
            'courier_type' => 'Express',
            'weight' => 2.5,
            'billing_amount' => 1250.00,
            'status' => 'In Transit'
        ]);
    }
}
