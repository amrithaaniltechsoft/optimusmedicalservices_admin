<?php

namespace App\Filament\Resources\PageHeroes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageHeroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page Banner Content')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('page_name')
                            ->label('Page')
                            ->disabled(),
                        TextInput::make('eyebrow')
                            ->label('Eyebrow')
                            ->maxLength(255),
                        TextInput::make('title')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Banner Background Image')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Banner Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('hero')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
