<?php

namespace App\Filament\Resources\BarangMasuks\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BarangMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_transaksi')
                    ->unique(ignoreRecord: true)//mencegah duplikasi
                    ->required(),
                Hidden::make('tipe_transaksi')
                    ->label('Tipe Transaksi')
                    ->default('Transaksi Masuk')
                    ->in(['Transaksi Masuk']) // Validasi backend Laravel: menolak jika nilai bukan 'Transaksi Masuk'
                    ->required(),
                Select::make('nama_kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->required(),
                Select::make('nama_supplier')
                    ->relationship('supplier', 'nama_supplier')
                    ->required(),
                Select::make('nama_unit')
                    ->relationship('unit', 'nama_unit')
                    ->required(),
                Select::make('nama_produk')
                    ->relationship('product', 'nama_produk')
                    ->required(),
                TextInput::make('jumlah_masuk')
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
