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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('type', ['Selada', 'Pakcoy', 'Kangkung', 'Bayam']);
            $table->decimal('avg_weight_grams', 8, 2)->default(80);
            $table->decimal('min_weight_grams', 8, 2)->default(70);
            $table->decimal('max_weight_grams', 8, 2)->default(90);
            $table->decimal('price_per_pack', 10, 2)->default(0);
            $table->decimal('price_per_kg', 10, 2)->default(20000);
            $table->integer('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
