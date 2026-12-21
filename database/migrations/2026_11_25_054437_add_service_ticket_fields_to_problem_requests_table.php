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
        Schema::table('problem_requests', function (Blueprint $table) {
            $table->string('ticket_serial_number', 120)->nullable();
            $table->string('ticket_equipment_type', 160)->nullable();
            $table->text('ticket_inspection_defects')->nullable();
            $table->text('ticket_service_rendered')->nullable();
            $table->text('ticket_remarks')->nullable();
            $table->string('ticket_service_technician', 120)->nullable();
            $table->string('ticket_noted_by', 120)->nullable();
            $table->string('ticket_acknowledged_by', 120)->nullable();
            $table->string('ticket_signature_mode', 20)->nullable();
            $table->text('ticket_signature_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('problem_requests', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_serial_number',
                'ticket_equipment_type',
                'ticket_inspection_defects',
                'ticket_service_rendered',
                'ticket_remarks',
                'ticket_service_technician',
                'ticket_noted_by',
                'ticket_acknowledged_by',
                'ticket_signature_mode',
                'ticket_signature_data',
            ]);
        });
    }
};
