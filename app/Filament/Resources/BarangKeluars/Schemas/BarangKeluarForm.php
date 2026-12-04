<?php

namespace App\Filament\Resources\BarangKeluars\Schemas;

use App\Models\BarangKeluar;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Set;


class BarangKeluarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
             ->components([
                TextInput::make('kode_transaksi') // sesuaikan nama kolomnya
                    ->label('Nomor Surat Jalan / Kode')
                    ->default(fn () => BarangKeluar::generateKodeTransaksi())
                    ->disabled()
                    ->dehydrated() // Wajib agar nilai tetap dikirim ke database saat form disubmit
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('tipe_transaksi')
                    ->label('Tipe Transaksi')
                    ->disabled()
                    ->default('Transaksi Keluar')
                    ->in(['Transaksi Keluar']) // Validasi backend Laravel: menolak jika nilai bukan 'IN'
                    ->required(),
                Select::make('nama_produk')
                    ->label('Nama Produk')
                    ->relationship('product', 'nama_produk')
                    ->searchable()
                    ->preload()
                    ->afterStateUpdated(function ($state, Set $set) {
                        // $state berisi ID dari product yang dipilih
                        $product = Product::find($state);

                        if ($product) {
                            // ⚠️ PENTING: Sesuaikan nama kolom foreign key di tabel 'products' milikmu!
                            // Misalnya di tabel products kolomnya bernama 'supplier_id' atau 'nama_supplier'
                            $set('nama_supplier', $product->supplier_id); // ganti ke $product->nama_supplier jika nama kolomnya itu
                            $set('nama_kategori', $product->kategori_id); // ganti ke $product->nama_kategori jika nama kolomnya itu
                            $set('nama_unit', $product->unit_id);         // ganti ke $product->nama_unit jika nama kolomnya itu
                        } else {
                            $set('nama_supplier', null);
                            $set('nama_kategori', null);
                            $set('nama_unit', null);
                        }
                    })
                    ->required(),
                Select::make('nama_supplier')
                    ->label('Nama Supplier')
                    ->relationship('supplier', 'nama_supplier')
                    ->required(),

                Select::make('nama_kategori')
                    ->label('Nama Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->required(),

                Select::make('nama_unit')
                    ->label('Nama Unit')
                    ->relationship('unit', 'nama_unit')
                    ->required(),
                TextInput::make('jumlah_keluar')
                    ->required()
                    ->numeric(),
                TextInput::make('harga_beli')
                    ->required()
                    ->numeric(),
                TextInput::make('harga_jual')
                    ->required()
                    ->numeric(),
                TextInput::make('keterangan'),
            ]);
    }
}
