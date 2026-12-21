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
        Schema::table('computers', function (Blueprint $table) {
            $table->string('device_type', 24)->nullable();
            $table->string('storage_type', 40)->nullable();
            $table->string('storage_capacity', 40)->nullable();
            $table->string('screen_size', 40)->nullable();
            $table->string('graphics', 120)->nullable();
            $table->string('monitor_asset_id', 80)->nullable()->unique();
            $table->string('monitor_serial_number', 120)->nullable()->unique();
            $table->string('monitor_manufacturer', 80)->nullable();
            $table->string('monitor_model', 160)->nullable();
            $table->string('monitor_screen_size', 40)->nullable();
            $table->string('monitor_resolution', 60)->nullable();
            $table->json('peripherals')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->dropUnique('computers_monitor_asset_id_unique');
            $table->dropUnique('computers_monitor_serial_number_unique');
            $table->dropColumn([
                'device_type',
                'storage_type',
                'storage_capacity',
                'screen_size',
                'graphics',
                'monitor_asset_id',
                'monitor_serial_number',
                'monitor_manufacturer',
                'monitor_model',
                'monitor_screen_size',
                'monitor_resolution',
                'peripherals',
            ]);
        });
    }
};
