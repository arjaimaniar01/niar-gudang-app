<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangKeluar extends Model
{
    //No Barang Keluar
    protected static function booted(){
        static::creating(function ($model){
            if (empty($model->kode_transaksi)) {
                $model->kode_transaksi = self::generateKodeTransaksi();
            }

        });
    }

    public static function generateKodeTransaksi(): string
    {
        $tahun = Carbon::now()->format('Y');
        $bulan = Carbon::now()->format('m');

        //ambil transaksi terakhir ditahun berjalan
        $lasttransaksi = self::whereYear('created_at', $tahun)
            ->orderBy('created_at', 'desc')
            ->first();  
        
        $nextNumber = 1; // default jika tidak ada transaksi sebelumnya
        if($lasttransaksi && preg_match('/BK-(\d{4})/', $lasttransaksi->kode_transaksi, $matches)){
            $lastNumber = (int) $matches[1];
            $nextNumber = $lastNumber + 1;
        }

        $formatNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        //hasil
        return "BK/{$tahun}{$bulan}/{$formatNumber}";
    }

    protected $fillable = [
        'kode_transaksi',
        'tipe_transaksi',
        'nama_produk',
        'nama_supplier',
        'nama_kategori',
        'nama_unit',
        'jumlah_keluar',
        'harga_beli',
        'harga_jual',
        'keterangan',
    ];
    public function kategori(){
        return $this->belongsTo(Kategori::class, 'nama_kategori');
    }
    public function unit(){
        return $this->belongsTo(Units::class, 'nama_unit');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'nama_produk');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'nama_supplier');
    }
}
