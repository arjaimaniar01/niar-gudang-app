<?php

namespace App\Filament\Resources\BarangKeluars\Schemas;

use App\Models\BarangKeluar;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;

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
                Select::make('nama_supplier')
                    ->required()
                    ->relationship('supplier', 'nama_supplier'),
                Select::make('nama_kategori')
                    ->required()
                    ->relationship('kategori', 'nama_kategori'),
                Select::make('nama_produk')
                    ->required()
                    ->relationship('product', 'nama_produk'),
                Select::make('nama_unit')
                    ->required()
                    ->relationship('unit', 'nama_unit'),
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
