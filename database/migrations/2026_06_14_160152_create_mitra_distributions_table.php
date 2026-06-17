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
        Schema::create('mitra_distributions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('mitra_id')->constrained('users')->onDelete('cascade');
            $table->string('mitra_name');
            $table->enum('status', ['Didistribusikan', 'Laporan Ditulis', 'Selesai'])->default('Didistribusikan');
            $table->enum('payment_method', ['Tunai', 'ShopeePay', 'Transfer Bank'])->nullable();
            $table->string('payment_proof_url')->nullable();
            $table->string('invoice_number')->nullable();
            $table->decimal('total_payment', 12, 2)->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_distributions');
    }
};
