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
        Schema::create('computers', function (Blueprint $table) {
            $table->id();
            $table->string('asset_id')->unique();
            $table->string('serial_number')->unique();
            $table->string('manufacturer', 80);
            $table->string('model', 160);
            $table->string('processor')->nullable();
            $table->string('memory', 80)->nullable();
            $table->string('storage', 80)->nullable();
            $table->string('operating_system', 120)->nullable();
            $table->string('location', 120);
            $table->string('status', 30)->default('available');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('warranty_expires')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
};
