<?php
// FILE: database/migrations/xxxx_create_pelanggan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('pelanggan_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('nama_pelanggan');
            $table->text('alamat')->nullable();
            $table->string('nomor_telepon', 15)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('pelanggan');
    }
};