<?php

namespace App\Filament\Resources\CompanyScales\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyScaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Section Content')
                    ->description('Text displayed in the "Scaling up with purpose and vision." section.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('eyebrow')
                            ->label('Section Eyebrow')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('button_label')
                            ->label('Button Text')
                            ->default('Learn more about us')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('title')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Key Statistics')
                    ->description('Animated metric cards shown below the heading.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('stats')
                            ->label('Stats')
                            ->columns(3)
                            ->schema([
                                TextInput::make('target')
                                    ->label('Number')
                                    ->numeric()
                                    ->required(),
                                TextInput::make('suffix')
                                    ->label('Suffix (optional)')
                                    ->placeholder('e.g. +')
                                    ->maxLength(20),
                                TextInput::make('label')
                                    ->label('Label')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->addActionLabel('Add stat')
                            ->defaultItems(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
