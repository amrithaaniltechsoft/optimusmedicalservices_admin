<?php

namespace App\Filament\Resources\ContactBanners;

use App\Filament\Resources\ContactBanners\Pages\CreateContactBanner;
use App\Filament\Resources\ContactBanners\Pages\EditContactBanner;
use App\Filament\Resources\ContactBanners\Pages\ListContactBanners;
use App\Filament\Resources\ContactBanners\Schemas\ContactBannerForm;
use App\Filament\Resources\ContactBanners\Tables\ContactBannersTable;
use App\Models\ContactBanner;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ContactBannerResource extends Resource
{
    protected static ?string $model = ContactBanner::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Contact Banner';

    protected static ?string $modelLabel = 'Contact Banner';

    protected static ?string $pluralModelLabel = 'Contact Banner';

    protected static ?string $recordTitleAttribute = 'heading';

    public static function form(Schema $schema): Schema
    {
        return ContactBannerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactBannersTable::configure($table);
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
            'index' => ListContactBanners::route('/'),
            'create' => CreateContactBanner::route('/create'),
            'edit' => EditContactBanner::route('/{record}/edit'),
        ];
    }
}
