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
        Schema::create('mitra_distribution_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_distribution_id')->constrained()->onDelete('cascade');
            $table->string('vegetable');
            $table->integer('distributed_qty');
            $table->integer('sold_qty')->nullable();
            $table->integer('unsold_qty')->nullable();
            $table->integer('return_qty')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_distribution_items');
    }
};
