<?php
// FILE: database/migrations/xxxx_create_detailpenjualan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detailpenjualan', function (Blueprint $table) {
            $table->increments('detail_id');
            $table->unsignedInteger('penjualan_id');
            $table->unsignedInteger('produk_id');
            $table->integer('jumlah_produk');
            $table->decimal('sub_total', 10, 2);
            $table->timestamps();

            $table->foreign('penjualan_id')->references('penjualan_id')->on('penjualan')->onDelete('cascade');
            $table->foreign('produk_id')->references('produk_id')->on('produk')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('detailpenjualan');
    }
};