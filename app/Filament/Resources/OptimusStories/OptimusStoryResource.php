<?php

namespace App\Filament\Resources\OptimusStories;

use App\Filament\Resources\OptimusStories\Pages\CreateOptimusStory;
use App\Filament\Resources\OptimusStories\Pages\EditOptimusStory;
use App\Filament\Resources\OptimusStories\Pages\ListOptimusStories;
use App\Filament\Resources\OptimusStories\Schemas\OptimusStoryForm;
use App\Filament\Resources\OptimusStories\Tables\OptimusStoriesTable;
use App\Models\OptimusStory;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class OptimusStoryResource extends Resource
{
    protected static ?string $model = OptimusStory::class;

    protected static string|UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Optimus Story';

    protected static ?string $modelLabel = 'Optimus Story';

    protected static ?string $pluralModelLabel = 'Optimus Story';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return OptimusStoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OptimusStoriesTable::configure($table);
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
            'index' => ListOptimusStories::route('/'),
            'create' => CreateOptimusStory::route('/create'),
            'edit' => EditOptimusStory::route('/{record}/edit'),
        ];
    }
}
