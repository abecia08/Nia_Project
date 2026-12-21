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
        Schema::create('software', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('version', 80)->nullable();
            $table->string('publisher', 120);
            $table->string('category', 40);
            $table->string('license_type', 30);
            $table->unsignedInteger('license_count')->nullable();
            $table->unsignedInteger('seats_used')->default(0);
            $table->date('renewal_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software');
    }
};
