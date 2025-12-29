<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('session_id')->nullable()->constrained('attendance_qr_sessions')->nullOnDelete();
            $table->date('attendance_date');
            
            $table->timestamp('checkin_at')->nullable();
            $table->timestamp('checkout_at')->nullable();
            
            $table->enum('status', ['present', 'late', 'absent', 'leave', 'sick', 'duty', 'off'])->default('present');
            
            // GPS Location Check-in
            $table->decimal('checkin_lat', 10, 7)->nullable();
            $table->decimal('checkin_lng', 10, 7)->nullable();
            $table->decimal('checkin_accuracy', 8, 2)->nullable();
            
            // GPS Location Check-out
            $table->decimal('checkout_lat', 10, 7)->nullable();
            $table->decimal('checkout_lng', 10, 7)->nullable();
            $table->decimal('checkout_accuracy', 8, 2)->nullable();
            
            $table->text('note')->nullable();
            $table->text('device_info')->nullable();
            
            $table->timestamps();
            
            $table->index(['employee_id', 'attendance_date']);
            $table->unique(['employee_id', 'attendance_date', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
