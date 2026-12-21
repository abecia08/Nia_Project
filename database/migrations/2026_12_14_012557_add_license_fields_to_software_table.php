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
            $table->text('product_key')->nullable()->after('category');
            $table->date('activation_date')->nullable()->after('renewal_date');
            $table->unsignedInteger('duration_months')->nullable()->after('activation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('software', function (Blueprint $table) {
            $table->dropColumn(['product_key', 'activation_date', 'duration_months']);
        });
    }
};
