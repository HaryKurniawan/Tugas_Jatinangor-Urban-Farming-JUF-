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
        Schema::create('q_c_records', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('vegetable');
            $table->decimal('harvest_weight_kg', 8, 2);
            $table->integer('resulting_packs');
            $table->string('officer_name');
            $table->text('notes')->nullable();
            $table->json('checklist');
            $table->string('image_weighing')->nullable();
            $table->string('image_packaging')->nullable();
            $table->string('image_qc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('q_c_records');
    }
};
