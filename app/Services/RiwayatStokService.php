<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class RiwayatStokService
{
    /**
     * @return Collection<int, stdClass>
     */
    public function getRiwayat(int $produkId): Collection
    {
        $produk = Product::query()->findOrFail($produkId);

        $masuk = DB::table('barang_masuks')
            ->join('suppliers', 'suppliers.id', '=', 'barang_masuks.nama_supplier')
            ->where('barang_masuks.nama_produk', $produkId)
            ->select([
                'barang_masuks.id',
                'barang_masuks.kode_transaksi',
                'barang_masuks.created_at',
                'suppliers.nama_supplier',
                'barang_masuks.jumlah_masuk as jumlah',
                DB::raw('0 as jumlah_keluar'),
                'barang_masuks.harga_beli',
                'barang_masuks.harga_jual',
                'barang_masuks.keterangan',
                DB::raw("'Masuk' as tipe"),
            ]);

        $keluar = DB::table('barang_keluars')
            ->join('suppliers', 'suppliers.id', '=', 'barang_keluars.nama_supplier')
            ->where('barang_keluars.nama_produk', $produkId)
            ->select([
                'barang_keluars.id',
                'barang_keluars.kode_transaksi',
                'barang_keluars.created_at',
                'suppliers.nama_supplier',
                DB::raw('0 as jumlah'),
                'barang_keluars.jumlah_keluar',
                'barang_keluars.harga_beli',
                'barang_keluars.harga_jual',
                'barang_keluars.keterangan',
                DB::raw("'Keluar' as tipe"),
            ]);

        $transaksi = $masuk
            ->unionAll($keluar)
            ->orderBy('created_at')
            ->orderBy('id')
            ->orderBy('tipe')
            ->get();

        $stok = (int) $produk->stok_awal;
        $stokAwal = (object) [
            'created_at' => $produk->created_at,
            'nama_supplier' => '-',
            'kode_transaksi' => '-',
            'tipe' => 'Stok Awal',
            'jumlah' => 0,
            'jumlah_keluar' => 0,
            'harga_beli' => 0,
            'harga_jual' => 0,
            'keterangan' => 'Saldo awal produk',
            'stok_awal' => 0,
            'stok_akhir' => $stok,
        ];

        return collect([$stokAwal])->concat($transaksi->map(function (stdClass $item) use (&$stok): stdClass {
            $item->stok_awal = $stok;
            $stok += $item->jumlah - $item->jumlah_keluar;
            $item->stok_akhir = $stok;

            return $item;
        }))->values();
    }

    public function getStokSekarang(int $produkId): int
    {
        return (int) Product::query()->findOrFail($produkId)->stock;
    }
}
