<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
        $table->id();
        $table->string('kode_transaksi')->unique();
        $table->date('tanggal');
        $table->decimal('subtotal', 15, 2);
        $table->decimal('diskon_persen', 5, 2)->default(0); // contoh: 10 = 10%
        $table->decimal('total', 15, 2);
        $table->timestamps();
    });
    }
    public function down(): void
    {

    }
};
