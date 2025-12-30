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
        Schema::create('form_twos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panel_id')->constrained('panels')->cascadeOnDelete();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            $table->string('barcode',150);
            $table->string('panel_side')->nullable();
            $table->string('ic_status')->nullable();
            $table->integer('no_of_ic')->nullable();
            $table->string('engineer_name')->nullable();
            $table->integer('no_of_tp')->nullable();
            $table->integer('no_of_led')->nullable();
            $table->string('engineer_name_2')->nullable();

            $table->boolean('is_completed')->default(false);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_twos');
    }
};
