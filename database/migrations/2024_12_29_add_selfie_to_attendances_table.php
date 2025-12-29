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
        Schema::table('attendances', function (Blueprint $table) {
            // Add selfie photo fields
            $table->string('checkin_selfie_path')->nullable()->after('checkin_accuracy');
            $table->string('checkout_selfie_path')->nullable()->after('checkout_accuracy');
            
            // Update status enum to add for time tracking
            // Note: This will be handled via status with descriptive note
            $table->string('checkin_note')->nullable()->after('note');
            $table->string('checkout_note')->nullable()->after('checkin_note');
            
            // Add late detection fields
            $table->boolean('is_checkin_late')->default(false)->after('status');
            $table->integer('late_minutes')->nullable()->after('is_checkin_late')->comment('Menit terlambat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'checkin_selfie_path',
                'checkout_selfie_path',
                'checkin_note',
                'checkout_note',
                'is_checkin_late',
                'late_minutes',
            ]);
        });
    }
};
