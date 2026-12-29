<?php

namespace App\Filament\Resources\AboutPillars\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AboutPillarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('About Us Pillars')
                    ->description('Three core pillars displayed on the About Us page.')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('section_title')
                            ->label('Section Label')
                            ->default('About Us Pillars')
                            ->required()
                            ->maxLength(255),
                        Repeater::make('pillars')
                            ->label('Pillars')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->required(),
                            ])
                            ->addActionLabel('Add pillar')
                            ->defaultItems(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
