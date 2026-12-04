<?php

namespace App\Filament\Resources\RiwayatStoks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RiwayatStokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_produk')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('tanggal_transaksi')
                    ->required(),
                Select::make('jenis_transaksi')
                    ->options(['masuk' => 'Masuk', 'keluar' => 'Keluar'])
                    ->required(),
                TextInput::make('jumlah_transaksi')
                    ->required()
                    ->numeric(),
                TextInput::make('stok_awal')
                    ->required()
                    ->numeric(),
                TextInput::make('stok_akhir')
                    ->required()
                    ->numeric(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
