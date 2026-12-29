<?php

namespace App\Filament\Resources\AboutPillars;

use App\Filament\Resources\AboutPillars\Pages\CreateAboutPillar;
use App\Filament\Resources\AboutPillars\Pages\EditAboutPillar;
use App\Filament\Resources\AboutPillars\Pages\ListAboutPillars;
use App\Filament\Resources\AboutPillars\Schemas\AboutPillarForm;
use App\Filament\Resources\AboutPillars\Tables\AboutPillarsTable;
use App\Models\AboutPillar;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class AboutPillarResource extends Resource
{
    protected static ?string $model = AboutPillar::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'About Pillars';

    protected static ?string $modelLabel = 'About Pillars';

    protected static ?string $pluralModelLabel = 'About Pillars';

    protected static ?string $recordTitleAttribute = 'section_title';

    public static function form(Schema $schema): Schema
    {
        return AboutPillarForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutPillarsTable::configure($table);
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
            'index' => ListAboutPillars::route('/'),
            'create' => CreateAboutPillar::route('/create'),
            'edit' => EditAboutPillar::route('/{record}/edit'),
        ];
    }
}
