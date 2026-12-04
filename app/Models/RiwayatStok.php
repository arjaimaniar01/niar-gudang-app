<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';

    protected $fillable = [
        'nama_produk',
        'tanggal_transaksi',
        'jenis_transaksi',
        'jumlah_transaksi',
        'stok_awal',
        'stok_akhir',
        'keterangan',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'nama_produk');
    }

    //stok history
      public static function getRiwayatLengkap()
    {
        $barangMasuk = DB::table('barang_masuks')
            ->select(
                'nama_produk',
                'created_at as tanggal_transaksi',
                'tipe_transaksi as jenis_transaksi',
                'jumlah_masuk as jumlah_transaksi',
                DB::raw("'masuk' as arah"),
                'keterangan'
            );

        $barangKeluar = DB::table('barang_keluars')
            ->select(
                'nama_produk',
                'created_at as tanggal_transaksi',
                'tipe_transaksi as jenis_transaksi',
                'jumlah_keluar as jumlah_transaksi',
                DB::raw("'keluar' as arah"),
                'keterangan'
            );

        // 1. Urutkan dari yang terlama (asc) agar perhitungan stok berurutan
        $transaksi = $barangMasuk->unionAll($barangKeluar)
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        // 2. Hitung stok berjalan (running balance) untuk masing-masing produk
        $stokPerProduk = [];

        $riwayat = $transaksi->map(function ($item) use (&$stokPerProduk) {
            $nama = $item->nama_produk;
            $stokAwal = $stokPerProduk[$nama] ?? 0;

            if ($item->arah === 'masuk') {
                $stokAkhir = $stokAwal + $item->jumlah_transaksi;
            } else {
                $stokAkhir = $stokAwal - $item->jumlah_transaksi;
            }

            // Simpan stok terakhir untuk transaksi produk ini berikutnya
            $stokPerProduk[$nama] = $stokAkhir;

            $item->stok_awal = $stokAwal;
            $item->stok_akhir = $stokAkhir;

            return $item;
        });

        // 3. Kembalikan urutan dari transaksi terbaru (desc)
        return $riwayat->sortByDesc('tanggal_transaksi')->values();
    }

}

