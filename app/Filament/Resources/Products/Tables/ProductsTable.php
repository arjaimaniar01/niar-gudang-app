<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use App\Services\RiwayatStokService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('barcode')
                    ->searchable(),
                TextColumn::make('nama_produk')
                    ->searchable(),
                TextColumn::make('supplier.nama_supplier')
                    ->searchable(),
                TextColumn::make('gambar')
                    ->searchable(),
                TextColumn::make('stock')
                    ->searchable(),
                TextColumn::make('harga_beli')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('harga_jual')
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
                ViewAction::make(),
                EditAction::make(),
                Action::make('riwayat')
                    ->label('Riwayat Stok')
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
