<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parking_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('slot_id')->constrained('parking_slots')->cascadeOnDelete();

            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();

            $table->integer('total_minutes')->nullable();
            $table->integer('total_price')->nullable();

            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');

            $table->string('qr_code')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_transactions');
    }
};
