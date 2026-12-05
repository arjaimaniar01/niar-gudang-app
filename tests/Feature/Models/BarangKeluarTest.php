<?php

namespace Tests\Feature\Models;

use App\Models\BarangKeluar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BarangKeluarTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_transaction_codes_increment_for_each_outgoing_record(): void
    {
        $this->travelTo('2026-12-05 12:00:00');

        $kategoriId = DB::table('kategoris')->insertGetId([
            'nama_kategori' => 'Kategori Uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $supplierId = DB::table('suppliers')->insertGetId([
            'nama_supplier' => 'Supplier Uji',
            'alamat' => 'Alamat Uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $unitId = DB::table('units')->insertGetId([
            'nama_unit' => 'Unit Uji',
            'symbol_unit' => 'UU',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $productId = DB::table('products')->insertGetId([
            'sku' => 'SKU-UJI',
            'barcode' => 'BARCODE-UJI',
            'nama_kategori' => $kategoriId,
            'nama_supplier' => $supplierId,
            'nama_unit' => $unitId,
            'nama_produk' => 'Produk Uji',
            'stock' => '10',
            'stok_awal' => 10,
            'harga_beli' => 100,
            'harga_jual' => 150,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $transactionData = [
            'tipe_transaksi' => 'Transaksi Keluar',
            'nama_produk' => $productId,
            'nama_supplier' => $supplierId,
            'nama_kategori' => $kategoriId,
            'nama_unit' => $unitId,
            'jumlah_keluar' => 1,
            'harga_beli' => 100,
            'harga_jual' => 150,
        ];

        $firstTransaction = BarangKeluar::query()->create($transactionData);
        $secondTransaction = BarangKeluar::query()->create($transactionData);

        $this->assertSame('BK/202612/0001', $firstTransaction->kode_transaksi);
        $this->assertSame('BK/202612/0002', $secondTransaction->kode_transaksi);
    }
}
