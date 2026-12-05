<?php

namespace App\Filament\Resources\RiwayatStoks\Tables;

use App\Models\Product;
use App\Services\RiwayatStokService;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RiwayatStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->searchable(),
                TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('lihat_riwayat')
                    ->label('Lihat Riwayat')
                    ->icon('heroicon-o-clock')
                    ->color('info')
                    ->modalHeading(fn (Product $record): string => "Riwayat Stok: {$record->nama_produk}")
                    ->modalContent(fn (Product $record) => view('filament.riwayat-stoks.riwayat-stok', [
                        'produk' => $record,
                        'riwayat' => app(RiwayatStokService::class)->getRiwayat($record->id),
                        'stok' => app(RiwayatStokService::class)->getStokSekarang($record->id),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ]);
    }
}
