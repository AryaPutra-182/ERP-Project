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
    Schema::table('purchase_orders', function (Blueprint $table) {
        // Tambahkan 2 kolom baru ini
        $table->date('po_date')->nullable()->after('vendor_reference');
        $table->string('shipping_location')->nullable()->after('currency');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            //
        });
    }
};
