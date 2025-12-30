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
        Schema::create('form_threes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_id')->constrained('panels')->cascadeOnDelete();
             $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            $table->string('ic_qc')->nullable();
            $table->text('ic_qc_remark')->nullable();
            $table->string('full_fitting')->nullable();
            $table->string('silicon_applying')->nullable();
            $table->boolean('is_completed')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_threes');
    }
};
