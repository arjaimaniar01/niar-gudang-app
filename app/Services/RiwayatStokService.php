
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RiwayatStokService
{
    public function getRiwayat(int $produkId)
    {
        $masuk = DB::table('barang_masuks')
            ->where('nama_produk', $produkId)
            ->select([
                'id',
                'kode_transaksi',
                'created_at',
                'jumlah_masuk as jumlah',
                DB::raw('0 as jumlah_keluar'),
                DB::raw("'Masuk' as tipe"),
                'keterangan',
            ]);

        $keluar = DB::table('barang_keluars')
            ->where('nama_produk', $produkId)
            ->select([
                'id',
                'kode_transaksi',
                'created_at',
                DB::raw('0 as jumlah'),
                'jumlah_keluar',
                DB::raw("'Keluar' as tipe"),
                'keterangan',
            ]);

        $transaksi = $masuk
            ->unionAll($keluar)
            ->orderBy('created_at')
            ->get();

        $stok = 0;

        return $transaksi->map(function ($item) use (&$stok) {

            $stok += $item->jumlah;
            $stok -= $item->jumlah_keluar;

            $item->stok_akhir = $stok;

            return $item;
        })->sortByDesc('created_at')->values();
    }

    public function getStokSekarang(int $produkId): int
    {
        $masuk = DB::table('barang_masuks')
            ->where('nama_produk', $produkId)
            ->sum('jumlah_masuk');

        $keluar = DB::table('barang_keluars')
            ->where('nama_produk', $produkId)
            ->sum('jumlah_keluar');

        return $masuk - $keluar;
    }
}
