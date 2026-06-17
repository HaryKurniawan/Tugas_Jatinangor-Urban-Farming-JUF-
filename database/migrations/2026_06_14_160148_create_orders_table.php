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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->enum('customer_type', ['Reguler', 'Katering']);
            $table->decimal('total_payment', 12, 2)->default(0);
            $table->enum('status', [
                'Menunggu Pembayaran',
                'Menunggu Validasi Pembayaran',
                'Pembayaran Diterima',
                'Sedang Diproses',
                'Diproses',
                'Sedang Dikemas',
                'Siap Dikirim',
                'Sedang Dikirim',
                'Telah Diterima',
                'Selesai',
                'Menunggu Produksi',
                'Dalam Masa PO',
                'Sedang Panen',
                'Sedang QC'
            ])->default('Menunggu Pembayaran');
            // Shipping details
            $table->string('receiver_name');
            $table->string('receiver_phone');
            $table->text('receiver_address');
            $table->string('receiver_subdistrict')->default('Jatinangor');
            $table->string('receiver_city')->default('Sumedang');
            $table->enum('shipping_method', ['Ambil Sendiri', 'Diantar Operasional JUF', 'GoSend'])->default('Ambil Sendiri');
            $table->decimal('shipping_fee', 10, 2)->default(0);
            // Payment details
            $table->enum('payment_method', ['Tunai di Kebun', 'COD', 'ShopeePay', 'Transfer Bank'])->default('Tunai di Kebun');
            $table->string('payment_proof_url')->nullable();
            $table->string('delivery_proof_url')->nullable();
            // GoSend
            $table->boolean('gosend_fee_added')->default(false);
            $table->boolean('gosend_fee_paid')->default(false);
            $table->string('gosend_payment_proof_url')->nullable();
            // PO
            $table->boolean('is_po')->default(false);
            $table->decimal('po_deficiency_kg', 8, 2)->nullable();
            $table->timestamp('po_est_available_date')->nullable();
            $table->json('status_logs')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
