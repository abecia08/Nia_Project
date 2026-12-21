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
        Schema::table('software', function (Blueprint $table) {
            $table->string('target_type', 20)->nullable()->after('renewal_date');
            $table->string('target_unit', 120)->nullable()->after('target_type');
            $table->foreignId('target_computer_id')
                ->nullable()
                ->after('target_unit')
                ->constrained('computers')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('software', function (Blueprint $table) {
            $table->dropConstrainedForeignId('target_computer_id');
            $table->dropColumn(['target_type', 'target_unit']);
        });
    }
};
