<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            $product->stok_awal = (int) ($product->stock ?? 0);
        });
    }

    public static function adjustStock(int $productId, int $amount): void
    {
        if ($amount === 0) {
            return;
        }

        $updated = static::query()->whereKey($productId)->increment('stock', $amount);

        if ($updated !== 1) {
            throw (new ModelNotFoundException)->setModel(static::class, [$productId]);
        }
    }

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'stok_awal' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'nama_kategori');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'nama_supplier');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Units::class, 'nama_unit');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class, 'nama_produk');
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(BarangKeluar::class, 'nama_produk');
    }

    protected $fillable = [
        'sku',
        'barcode',
        'nama_kategori',
        'nama_supplier',
        'nama_unit',
        'nama_produk',
        'deskripsi',
        'gambar',
        'stock',
        'stok_awal',
        'harga_beli',
        'harga_jual',
        // tambahkan kolom lain jika ada (misal: 'keterangan' atau 'singkatan')
    ];
}
