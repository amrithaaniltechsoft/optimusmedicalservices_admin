<?php

namespace App\Filament\Resources\SeoSettings\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SeoSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('page_name')
                            ->label('Page Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('page_key')
                            ->label('Route Key')
                            ->helperText('e.g. home, about-us, services, news-and-updates, customer-reviews, contact')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                    ]),

                Section::make('Meta Tags')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(500),
                        Textarea::make('meta_keywords')
                            ->label('Meta Keywords')
                            ->placeholder('keyword1, keyword2, keyword3')
                            ->rows(2),
                    ]),
            ]);
    }
}
