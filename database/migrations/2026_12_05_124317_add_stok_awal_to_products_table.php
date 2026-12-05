<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stok_awal')->default(0)->after('stock');
        });

        $jumlahMasuk = DB::table('barang_masuks')
            ->select('nama_produk', DB::raw('SUM(jumlah_masuk) as jumlah'))
            ->groupBy('nama_produk')
            ->pluck('jumlah', 'nama_produk');

        $jumlahKeluar = DB::table('barang_keluars')
            ->select('nama_produk', DB::raw('SUM(jumlah_keluar) as jumlah'))
            ->groupBy('nama_produk')
            ->pluck('jumlah', 'nama_produk');

        DB::table('products')
            ->orderBy('id')
            ->chunkById(500, function ($products) use ($jumlahMasuk, $jumlahKeluar): void {
                foreach ($products as $product) {
                    $stokAwal = (int) $product->stock;
                    $stokSaatIni = $stokAwal
                        + (int) ($jumlahMasuk[$product->id] ?? 0)
                        - (int) ($jumlahKeluar[$product->id] ?? 0);

                    DB::table('products')
                        ->where('id', $product->id)
                        ->update([
                            'stok_awal' => $stokAwal,
                            'stock' => (string) $stokSaatIni,
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stok_awal');
        });
    }
};
