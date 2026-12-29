<?php

namespace App\Filament\Resources\OptimusStories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OptimusStoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Story Content')
                    ->description('Heading and description for "The Optimus story" section on the home and about pages.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('eyebrow')
                            ->label('Section Eyebrow')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('title')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Collage Images')
                    ->description('Three images displayed in the Optimus story photo collage.')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image_1')
                            ->label('Main Image (Left)')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('about')
                            ->visibility('public'),
                        FileUpload::make('image_2')
                            ->label('Top Image (Right)')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('about')
                            ->visibility('public'),
                        FileUpload::make('image_3')
                            ->label('Bottom Image (Right)')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('about')
                            ->visibility('public'),
                    ]),

                Section::make('Foundation Badge & Rotating Values')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('foundation_year')
                            ->label('Foundation Year')
                            ->required()
                            ->maxLength(20),
                        TextInput::make('foundation_title')
                            ->label('Badge Title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('foundation_subtitle')
                            ->label('Badge Subtitle')
                            ->required()
                            ->maxLength(255),
                        Repeater::make('values')
                            ->label('Rotating Core Values')
                            ->simple(
                                TextInput::make('value')
                                    ->required()
                                    ->maxLength(100),
                            )
                            ->addActionLabel('Add value')
                            ->defaultItems(1)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
