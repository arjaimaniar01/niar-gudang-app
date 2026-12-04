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
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nama_produk')
                ->constrained('products')
                ->onDelete('cascade');
            $table->dateTime('tanggal_transaksi');
            $table->enum('jenis_transaksi', ['masuk', 'keluar']);
            $table->integer('jumlah_transaksi');
            $table->integer('stok_awal');
            $table->integer('stok_akhir');
            $table->text('keterangan')
            ->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};
