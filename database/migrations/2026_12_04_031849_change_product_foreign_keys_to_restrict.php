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
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropForeign(['nama_produk']);

            $table->foreign('nama_produk')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();
        });

        Schema::table('barang_keluars', function (Blueprint $table) {
            $table->dropForeign(['nama_produk']);

            $table->foreign('nama_produk')
                ->references('id')
                ->on('products')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('barang_masuks', function (Blueprint $table) {
            $table->dropForeign(['nama_produk']);

            $table->foreign('nama_produk')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();
        });

        Schema::table('barang_keluars', function (Blueprint $table) {
            $table->dropForeign(['nama_produk']);

            $table->foreign('nama_produk')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();
        });
    }
};
