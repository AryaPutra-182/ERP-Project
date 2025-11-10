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
    Schema::table('products', function (Blueprint $table) {
        // Ubah product_type dari ENUM menjadi JSON untuk menyimpan array checkbox
        $table->json('product_type')->nullable()->change(); 

        // Tambahkan 2 kolom baru
        $table->string('kategori')->nullable()->after('cost_price');
        $table->string('referensi')->nullable()->after('kategori');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
