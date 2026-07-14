<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('shipments', function (Blueprint $table) {
        $table->id();
        $table->string('tracking_number')->unique(); // <-- Add this missing line!

        // Sender & Receiver
        $table->string('sender_name');
        $table->string('sender_phone');
        $table->text('sender_address');
        $table->string('receiver_name');
        $table->string('receiver_phone');
        $table->text('receiver_address');

    
        $table->foreignId('branch_id')->constrained();
        $table->string('courier_type');
        $table->string('delivery_time');
        $table->decimal('weight', 8, 2);
        $table->decimal('billing_amount', 10, 2);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
