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
        Schema::table('software_license_assignments', function (Blueprint $table) {
            $table->text('license_email')->nullable();
            $table->text('license_password')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('software_license_assignments', function (Blueprint $table) {
            $table->dropColumn(['license_email', 'license_password']);
        });
    }
};
