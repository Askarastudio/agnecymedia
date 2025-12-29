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
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id');
            $table->time('checkin_start_time')->comment('Waktu mulai absensi (e.g., 06:00)');
            $table->time('checkin_end_time')->comment('Waktu akhir absensi tepat waktu (e.g., 08:00)');
            $table->time('checkout_start_time')->comment('Waktu mulai checkout (e.g., 17:00)');
            $table->time('checkout_end_time')->comment('Waktu akhir checkout (e.g., 18:00)');
            $table->boolean('require_gps')->default(true)->comment('Wajib menggunakan GPS');
            $table->decimal('gps_radius_meters', 8, 2)->default(100)->comment('Radius lokasi dalam meter');
            $table->boolean('require_selfie')->default(true)->comment('Wajib upload foto selfie');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Foreign Keys
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            
            // Indexes
            $table->unique('department_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');
    }
};
