<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
    Schema::create('detailpenjualan', function (Blueprint $table) {
    $table->id('DetailPenjualanID'); //primary key
    $table->string('DetailID');
    $table->string('PenjualanID');
    $table->string('ProdukID');
    $table->integer('JumlahProduk');
    $table->decimal('Subtotal', 12, 2);
    $table->timestamps();
});
    }
    public function down(): void
    {
        Schema::dropIfExists('detailpenjualan');
    }
};
