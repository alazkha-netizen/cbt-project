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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('guest_name', 255);
            $table->string('guest_phone', 20);
            $table->integer('guest_count')->default(1);
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('nights')->default(1);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_service', 12, 2)->default(0);
            $table->decimal('total_payment', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->enum('status', ['Pending', 'Confirmed', 'Cancelled', 'Completed'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
