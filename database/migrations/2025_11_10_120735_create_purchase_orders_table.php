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
    Schema::create('purchase_orders', function (Blueprint $table) {
        $table->id();
        $table->string('name')->nullable(); // cth: RFQ/2024/003

        // Relasi ke tabel 'partners'
        $table->foreignId('partner_id')->constrained('partners');

        $table->string('vendor_reference')->nullable(); // Referensi Pemasok
        $table->string('currency', 10)->nullable(); // Mata Uang
        $table->date('order_deadline')->nullable(); // Deadline Order
        $table->text('notes')->nullable();
        $table->decimal('total_amount', 12, 2)->default(0); // Estimated Subtotal

      $table->enum('status', ['draft', 'sent', 'confirmed', 'received', 'closed'])->default('draft');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
