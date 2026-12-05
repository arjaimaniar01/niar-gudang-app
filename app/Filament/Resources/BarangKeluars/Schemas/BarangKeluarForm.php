<?php

namespace App\Filament\Resources\BarangKeluars\Schemas;

use App\Models\BarangKeluar;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BarangKeluarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_transaksi')
                    ->label('Nomor Surat Jalan / Kode')
                    ->default(fn () => BarangKeluar::generateKodeTransaksi())
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('tipe_transaksi')
                    ->label('Tipe Transaksi')
                    ->disabled()
                    ->dehydrated()
                    ->default('Transaksi Keluar')
                    ->in(['Transaksi Keluar'])
                    ->required(),

                Select::make('nama_supplier')
                    ->label('Nama Supplier')
                    ->relationship('supplier', 'nama_supplier')
                    ->searchable()
                    ->live()
                    ->required()
                    ->afterStateUpdated(function (Set $set) {
                        $set('nama_kategori', null);
                        $set('nama_unit', null);
                        $set('nama_produk', null);
                        $set('harga_beli', null);
                        $set('harga_jual', null);
                    }),

                Select::make('nama_produk')
                    ->label('Nama Produk')
                    ->options(function (Get $get) {
                        $supplierId = $get('nama_supplier');

                        if (blank($supplierId)) {
                            return [];
                        }

                        return Product::where('nama_supplier', $supplierId)
                            ->orderBy('nama_produk')
                            ->pluck('nama_produk', 'id');
                    })
                    ->searchable()
                    ->live()
                    ->required()
                    ->disabled(fn (Get $get) => blank($get('nama_supplier')))
                    ->placeholder('Pilih supplier terlebih dahulu')
                    ->afterStateUpdated(function (?string $state, Get $get, Set $set) {
                        $product = filled($state)
                            ? Product::whereKey($state)
                                ->where('nama_supplier', $get('nama_supplier'))
                                ->first()
                            : null;

                        $set('nama_unit', $product?->nama_unit);
                        $set('nama_kategori', $product?->nama_kategori);
                        $set('harga_beli', $product?->harga_beli);
                        $set('harga_jual', $product?->harga_jual);
                    }),

                Select::make('nama_unit')
                    ->label('Nama Unit')
                    ->relationship('unit', 'nama_unit')
                    ->required()
                    ->disabled()
                    ->dehydrated(),

                Select::make('nama_kategori')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->required()
                    ->disabled()
                    ->dehydrated(),

                TextInput::make('jumlah_keluar')
                    ->label('Jumlah Keluar')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1),

                TextInput::make('harga_beli')
                    ->label('Harga Beli')
                    ->required()
                    ->prefix('Rp')
                    ->numeric(),

                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->required()
                    ->prefix('Rp')
                    ->numeric(),

                TextInput::make('keterangan')
                    ->label('Keterangan'),
            ]);
    }
}
