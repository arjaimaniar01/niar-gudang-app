<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    public function product()
    {
        return $this->belongsTo(Product::class, 'nama_produk');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'nama_supplier');
    }
    public function kategori(){
        return $this->belongsTo(Kategori::class, 'nama_kategori');
    }
    public function unit(){
        return $this->belongsTo(Units::class, 'nama_unit');
    }
     protected $fillable = [
        'id_transaksi',
        'tipe_transaksi',
        'kode_transaksi',
        'nama_kategori',
        'nama_unit',
        'nama_produk',
        'jumlah_masuk',
        'harga_beli',
        'harga_jual',  
        'nama_supplier',
        'keterangan',
        // tambahkan kolom lain jika ada (misal: 'keterangan' atau 'singkatan')
    ];
}
