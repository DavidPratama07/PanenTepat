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
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vegetable_id')->constrained('vegetables')->cascadeOnDelete();
            $table->foreignId('disease_id')->nullable()->constrained('diseases')->nullOnDelete();
            $table->string('detected_disease_name');
            $table->boolean('is_healthy')->default(false);
            $table->decimal('confidence_score', 5, 2);
            $table->string('image_path');
            $table->string('plant_block_name')->nullable();
            $table->enum('recovery_status', ['sakit', 'dalam_perawatan', 'sembuh'])->default('sakit');
            $table->json('ai_raw_recommendation');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};
