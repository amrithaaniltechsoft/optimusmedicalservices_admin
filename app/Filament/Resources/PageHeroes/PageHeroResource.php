<?php

namespace App\Filament\Resources\PageHeroes;

use App\Filament\Resources\PageHeroes\Pages\CreatePageHero;
use App\Filament\Resources\PageHeroes\Pages\EditPageHero;
use App\Filament\Resources\PageHeroes\Pages\ListPageHeroes;
use App\Filament\Resources\PageHeroes\Schemas\PageHeroForm;
use App\Filament\Resources\PageHeroes\Tables\PageHeroesTable;
use App\Models\PageHero;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class PageHeroResource extends Resource
{
    protected static ?string $model = PageHero::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Page Banners';

    protected static ?string $modelLabel = 'Page Banner';

    protected static ?string $pluralModelLabel = 'Page Banners';

    protected static ?string $recordTitleAttribute = 'page_name';

    public static function form(Schema $schema): Schema
    {
        return PageHeroForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PageHeroesTable::configure($table);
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
            'index' => ListPageHeroes::route('/'),
            'create' => CreatePageHero::route('/create'),
            'edit' => EditPageHero::route('/{record}/edit'),
        ];
    }
}
