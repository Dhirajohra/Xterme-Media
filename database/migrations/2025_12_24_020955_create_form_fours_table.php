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
        Schema::create('form_fours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_id')->constrained('panels')->cascadeOnDelete();
             $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            // Half fitting
            $table->string('half_faulty_patch')->nullable();
            $table->string('half_pixel_faulty')->nullable();
            $table->string('half_fault_location')->nullable();

            // Full fitting
            $table->string('full_faulty_patch')->nullable();
            $table->string('full_pixel_faulty')->nullable();
            $table->string('full_fault_location')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fours');
    }
};
