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
    Schema::create('partners', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Pemasok
        $table->string('tin_npwp', 50)->nullable(); // TIN / NPWP
        $table->string('internal_ref', 50)->nullable(); // Referensi Internal
        $table->enum('currency_type', ['Lokal', 'Internasional'])->nullable(); // Mata Uang

        // Info Kontak
        $table->string('contact_name')->nullable(); // Nama Kontak
        $table->string('email')->nullable();
        $table->string('website')->nullable();

        // Info Bank/Pembayaran
        $table->string('bank_name')->nullable(); // Nama Bank
        $table->string('payment_method')->nullable(); // Metode Pembayaran (kita buat string dulu)
        $table->string('payment_term')->nullable(); // Termin Pembayaran (kita buat string dulu)

        // Dokumen
        $table->string('npwp_file_url')->nullable(); // Link ke file NPWP
        $table->string('siup_nib_file_url')->nullable(); // Link ke file SIUP/NIB

        // Status & Catatan
        $table->enum('status', ['Aktif', 'Tidak Aktif'])->default('Aktif');
        $table->text('notes')->nullable(); // Catatan Tambahan

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
