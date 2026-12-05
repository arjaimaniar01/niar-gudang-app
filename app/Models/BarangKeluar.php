<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class BarangKeluar extends Model
{
    // No Barang Keluar
    protected static function booted(): void
    {
        static::creating(function (BarangKeluar $barangKeluar): void {
            if (empty($barangKeluar->kode_transaksi)) {
                $barangKeluar->kode_transaksi = self::generateKodeTransaksi();
            }
        });

        static::created(function (BarangKeluar $barangKeluar): void {
            Product::adjustStock((int) $barangKeluar->nama_produk, -(int) $barangKeluar->jumlah_keluar);
        });

        static::updated(function (BarangKeluar $barangKeluar): void {
            if (! $barangKeluar->wasChanged(['nama_produk', 'jumlah_keluar'])) {
                return;
            }

            DB::transaction(function () use ($barangKeluar): void {
                Product::adjustStock(
                    (int) $barangKeluar->getOriginal('nama_produk'),
                    (int) $barangKeluar->getOriginal('jumlah_keluar'),
                );
                Product::adjustStock(
                    (int) $barangKeluar->nama_produk,
                    -(int) $barangKeluar->jumlah_keluar,
                );
            });
        });

        static::deleted(function (BarangKeluar $barangKeluar): void {
            Product::adjustStock((int) $barangKeluar->nama_produk, (int) $barangKeluar->jumlah_keluar);
        });
    }

    public static function generateKodeTransaksi(): string
    {
        $tahun = Carbon::now()->format('Y');
        $bulan = Carbon::now()->format('m');

        $lastTransactionCode = self::query()
            ->whereYear('created_at', $tahun)
            ->orderByDesc('id')
            ->value('kode_transaksi');

        $lastNumber = 0;

        if (filled($lastTransactionCode) && preg_match('/^BK\/\d{6}\/(\d+)$/', $lastTransactionCode, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $formatNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);

        // hasil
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

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'nama_kategori');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Units::class, 'nama_unit');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'nama_produk');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'nama_supplier');
    }
}
