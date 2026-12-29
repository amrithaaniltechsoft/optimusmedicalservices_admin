<?php

namespace App\Filament\Resources\TrustStrips;

use App\Filament\Resources\TrustStrips\Pages\CreateTrustStrip;
use App\Filament\Resources\TrustStrips\Pages\EditTrustStrip;
use App\Filament\Resources\TrustStrips\Pages\ListTrustStrips;
use App\Filament\Resources\TrustStrips\Schemas\TrustStripForm;
use App\Filament\Resources\TrustStrips\Tables\TrustStripsTable;
use App\Models\TrustStrip;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class TrustStripResource extends Resource
{
    protected static ?string $model = TrustStrip::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Trust Strip';

    protected static ?string $modelLabel = 'Trust Strip';

    protected static ?string $pluralModelLabel = 'Trust Strip';

    protected static ?string $recordTitleAttribute = 'heading';

    public static function form(Schema $schema): Schema
    {
        return TrustStripForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrustStripsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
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
            'index' => ListTrustStrips::route('/'),
            'create' => CreateTrustStrip::route('/create'),
            'edit' => EditTrustStrip::route('/{record}/edit'),
        ];
    }
}
