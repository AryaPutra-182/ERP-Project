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
        $table->boolean('is_material')->default(false);
        $table->enum('product_type', ['Barang', 'Makanan', 'Layanan'])->nullable();
        $table->decimal('list_price', 10, 2)->nullable();
        $table->decimal('cost_price', 10, 2)->nullable();
        $table->string('internal_ref', 50)->nullable();
        $table->text('notes')->nullable();
        $table->string('image_url')->nullable();
        $table->timestamps(); // createdAt dan updatedAt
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
