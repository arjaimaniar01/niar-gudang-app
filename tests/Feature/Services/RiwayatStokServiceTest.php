<?php

namespace Tests\Feature\Services;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Product;
use App\Services\RiwayatStokService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RiwayatStokServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('suppliers', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_supplier');
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('stock')->default('0');
            $table->unsignedInteger('stok_awal')->default(0);
            $table->timestamps();
        });

        Schema::create('barang_masuks', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_transaksi');
            $table->string('tipe_transaksi')->default('Transaksi Masuk');
            $table->unsignedBigInteger('nama_kategori')->default(1);
            $table->unsignedBigInteger('nama_unit')->default(1);
            $table->unsignedBigInteger('nama_produk');
            $table->unsignedBigInteger('nama_supplier');
            $table->integer('jumlah_masuk');
            $table->decimal('harga_beli', 10, 2);
            $table->decimal('harga_jual', 10, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('barang_keluars', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_transaksi');
            $table->string('tipe_transaksi')->default('Transaksi Keluar');
            $table->unsignedBigInteger('nama_kategori')->default(1);
            $table->unsignedBigInteger('nama_unit')->default(1);
            $table->unsignedBigInteger('nama_produk');
            $table->unsignedBigInteger('nama_supplier');
            $table->integer('jumlah_keluar');
            $table->decimal('harga_beli', 10, 2);
            $table->decimal('harga_jual', 10, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function test_incoming_transactions_update_the_product_balance(): void
    {
        $product = $this->createProduct(10);
        $supplierId = $this->createSupplier('Supplier Masuk');
        $transaction = $this->createIncomingTransaction($product, $supplierId, 5);

        $this->assertSame(15, $product->fresh()->stock);

        $transaction->update(['jumlah_masuk' => 8]);

        $this->assertSame(18, $product->fresh()->stock);

        $transaction->delete();

        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_outgoing_transactions_update_the_product_balance(): void
    {
        $product = $this->createProduct(10);
        $supplierId = $this->createSupplier('Supplier Keluar');
        $transaction = $this->createOutgoingTransaction($product, $supplierId, 3);

        $this->assertSame(7, $product->fresh()->stock);

        $transaction->update(['jumlah_keluar' => 4]);

        $this->assertSame(6, $product->fresh()->stock);

        $transaction->delete();

        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_history_starts_with_opening_stock_then_lists_supplier_transactions_by_date(): void
    {
        $product = $this->createProduct(10);
        $incomingSupplierId = $this->createSupplier('Supplier Masuk');
        $outgoingSupplierId = $this->createSupplier('Supplier Keluar');
        $incoming = $this->createIncomingTransaction($product, $incomingSupplierId, 5);
        $outgoing = $this->createOutgoingTransaction($product, $outgoingSupplierId, 3);

        DB::table('barang_masuks')->where('id', $incoming->id)->update([
            'created_at' => '2026-01-01 09:00:00',
        ]);
        DB::table('barang_keluars')->where('id', $outgoing->id)->update([
            'created_at' => '2026-01-02 10:00:00',
        ]);

        $service = new RiwayatStokService;
        $riwayat = $service->getRiwayat($product->id);

        $this->assertCount(3, $riwayat);
        $this->assertSame('Stok Awal', $riwayat[0]->tipe);
        $this->assertSame(10, $riwayat[0]->stok_akhir);
        $this->assertSame('Supplier Masuk', $riwayat[1]->nama_supplier);
        $this->assertSame('2026-01-01 09:00:00', $riwayat[1]->created_at);
        $this->assertSame(15, $riwayat[1]->stok_akhir);
        $this->assertSame('Supplier Keluar', $riwayat[2]->nama_supplier);
        $this->assertSame('2026-01-02 10:00:00', $riwayat[2]->created_at);
        $this->assertSame(12, $riwayat[2]->stok_akhir);
        $this->assertSame(12, $service->getStokSekarang($product->id));
    }

    private function createProduct(int $openingStock): Product
    {
        return Product::query()->create(['stock' => $openingStock]);
    }

    private function createSupplier(string $name): int
    {
        return (int) DB::table('suppliers')->insertGetId(['nama_supplier' => $name]);
    }

    private function createIncomingTransaction(Product $product, int $supplierId, int $quantity): BarangMasuk
    {
        return BarangMasuk::query()->create([
            'kode_transaksi' => 'BM-001',
            'nama_produk' => $product->id,
            'nama_supplier' => $supplierId,
            'jumlah_masuk' => $quantity,
            'harga_beli' => 100,
            'harga_jual' => 150,
        ]);
    }

    private function createOutgoingTransaction(Product $product, int $supplierId, int $quantity): BarangKeluar
    {
        return BarangKeluar::query()->create([
            'kode_transaksi' => 'BK-001',
            'nama_produk' => $product->id,
            'nama_supplier' => $supplierId,
            'jumlah_keluar' => $quantity,
            'harga_beli' => 100,
            'harga_jual' => 150,
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('barang_keluars');
        Schema::dropIfExists('barang_masuks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('suppliers');

        parent::tearDown();
    }
}
