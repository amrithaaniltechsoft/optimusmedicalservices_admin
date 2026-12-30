<?php

namespace App\Filament\Resources\BannerImages;

use App\Filament\Resources\BannerImages\Pages\CreateBannerImage;
use App\Filament\Resources\BannerImages\Pages\EditBannerImage;
use App\Filament\Resources\BannerImages\Pages\ListBannerImages;
use App\Filament\Resources\BannerImages\Schemas\BannerImageForm;
use App\Filament\Resources\BannerImages\Tables\BannerImagesTable;
use App\Models\BannerImage;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BannerImageResource extends Resource
{
    protected static ?string $model = BannerImage::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Banner Image';

    protected static ?string $modelLabel = 'Banner Image';

    protected static ?string $pluralModelLabel = 'Banner Images';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BannerImageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannerImagesTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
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
            'index' => ListBannerImages::route('/'),
            'create' => CreateBannerImage::route('/create'),
            'edit' => EditBannerImage::route('/{record}/edit'),
        ];
    }
}
