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
    Schema::create('purchase_order_lines', function (Blueprint $table) {
        $table->id();

        // Relasi ke tabel 'purchase_orders' (Header)
        $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');

        // Relasi ke tabel 'products'
        $table->foreignId('product_id')->constrained('products');

        $table->string('description'); // Deskripsi item
        $table->decimal('quantity', 10, 2); // Unit
        $table->decimal('price_unit', 10, 2); // Harga satuan
        $table->decimal('price_subtotal', 12, 2); // (qty * price)
        $table->date('expected_delivery_date')->nullable();

        // Tidak perlu timestamps untuk lines
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_lines');
    }
};
