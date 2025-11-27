<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
{
    {
        Schema::create('penjualan_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penjualan_id');
            $table->string('nama_produk');
            $table->integer('qty');
            $table->integer('harga');
            $table->integer('total');
            $table->timestamps();

            $table->foreign('penjualan_id')->references('id')->on('penjualan')->onDelete('cascade');
        });
    }
};

    }
    public function down(): void
    {
        Schema::dropIfExists('penjualan_items');
    }
};
