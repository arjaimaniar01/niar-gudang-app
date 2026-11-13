<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Product;
use App\Models\Units;
use App\Models\Supplier;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => $this->faker->unique()->word(),
            'barcode' => $this->faker->unique()->ean13(),
            // Mengambil ID acak yang sudah ada, atau membuat data baru jika kosong:
            'nama_kategori' => Kategori::inRandomOrder()->first()->value('id') ?? Kategori::factory(),
            'nama_supplier' => Supplier::inRandomOrder()->first()->value('id') ?? Supplier::factory(),
            'nama_unit' => Units::inRandomOrder()->first()->value('id') ?? Units::factory(),
            'nama_produk' => $this->faker->word(),
            'deskripsi' => $this->faker->sentence(),
            'gambar' => $this->faker->imageUrl(),
            'stock' => $this->faker->numberBetween(0, 100),
            'harga_beli' => $this->faker->numberBetween(1000, 100000),
            'harga_jual' => $this->faker->numberBetween(1000, 100000),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
