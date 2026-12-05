<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class BarangMasuk extends Model
{
    protected static function booted(): void
    {
        static::created(function (BarangMasuk $barangMasuk): void {
            Product::adjustStock((int) $barangMasuk->nama_produk, (int) $barangMasuk->jumlah_masuk);
        });

        static::updated(function (BarangMasuk $barangMasuk): void {
            if (! $barangMasuk->wasChanged(['nama_produk', 'jumlah_masuk'])) {
                return;
            }

            DB::transaction(function () use ($barangMasuk): void {
                Product::adjustStock(
                    (int) $barangMasuk->getOriginal('nama_produk'),
                    -(int) $barangMasuk->getOriginal('jumlah_masuk'),
                );
                Product::adjustStock(
                    (int) $barangMasuk->nama_produk,
                    (int) $barangMasuk->jumlah_masuk,
                );
            });
        });

        static::deleted(function (BarangMasuk $barangMasuk): void {
            Product::adjustStock((int) $barangMasuk->nama_produk, -(int) $barangMasuk->jumlah_masuk);
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'nama_produk');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'nama_supplier');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'nama_kategori');
    }

    public function unit(): BelongsTo
    {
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
    ];
}
