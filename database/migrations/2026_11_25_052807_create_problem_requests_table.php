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
        Schema::create('problem_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->string('issue');
            $table->string('affected_asset');
            $table->string('requester');
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('priority', 20)->default('low');
            $table->string('assigned_to')->nullable();
            $table->string('status', 20)->default('open');
            $table->date('reported_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('problem_requests');
    }
};
