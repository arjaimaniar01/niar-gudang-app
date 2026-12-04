<?php

namespace App\Filament\Resources\RiwayatStoks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RiwayatStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_produk')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tanggal_transaksi')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('jenis_transaksi')
                    ->badge(),
                TextColumn::make('jumlah_transaksi')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stok_awal')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('stok_akhir')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
