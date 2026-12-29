<?php

namespace App\Filament\Resources\CompanyScales;

use App\Filament\Resources\CompanyScales\Pages\CreateCompanyScale;
use App\Filament\Resources\CompanyScales\Pages\EditCompanyScale;
use App\Filament\Resources\CompanyScales\Pages\ListCompanyScales;
use App\Filament\Resources\CompanyScales\Schemas\CompanyScaleForm;
use App\Filament\Resources\CompanyScales\Tables\CompanyScalesTable;
use App\Models\CompanyScale;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class CompanyScaleResource extends Resource
{
    protected static ?string $model = CompanyScale::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Company Scale';

    protected static ?string $modelLabel = 'Company Scale';

    protected static ?string $pluralModelLabel = 'Company Scale';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CompanyScaleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompanyScalesTable::configure($table);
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
            'index' => ListCompanyScales::route('/'),
            'create' => CreateCompanyScale::route('/create'),
            'edit' => EditCompanyScale::route('/{record}/edit'),
        ];
    }
}
