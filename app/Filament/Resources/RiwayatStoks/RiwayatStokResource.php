<?php

namespace App\Filament\Resources\RiwayatStoks;

use App\Filament\Resources\RiwayatStoks\Pages\ListRiwayatStoks;
use App\Filament\Resources\RiwayatStoks\Tables\RiwayatStoksTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class RiwayatStokResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'Produk';

    protected static ?string $pluralModelLabel = 'Riwayat Stok';

    protected static ?string $navigationLabel = 'Riwayat Stok';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('supplier');
    }

    public static function table(Table $table): Table
    {
        return RiwayatStoksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRiwayatStoks::route('/'),
        ];
    }
}
