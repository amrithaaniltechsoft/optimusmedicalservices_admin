<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Service Details')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->rows(3),
                        TextInput::make('overview_heading')
                            ->label('Overview Heading')
                            ->placeholder('e.g. How we verify Cashless and Reimbursement Claims')
                            ->maxLength(255),
                        Textarea::make('overview')
                            ->label('Overview')
                            ->rows(4),
                    ]),

                Section::make('Featured Image')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->disk('public')
                            ->directory('services')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),

                Section::make('Verification Scope & Process')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('highlights_heading')
                            ->label('Verification Scope Heading')
                            ->default('What we audit & validate')
                            ->maxLength(255),
                        Repeater::make('highlights')
                            ->label('Highlights (What we audit & validate)')
                            ->simple(
                                TextInput::make('highlight')
                                    ->required(),
                            )
                            ->addActionLabel('Add highlight')
                            ->defaultItems(1)
                            ->columnSpanFull(),
                        TextInput::make('process_heading')
                            ->label('Investigation Process Heading')
                            ->default('Step-by-step investigation process')
                            ->maxLength(255),
                        Repeater::make('process')
                            ->label('Investigation Process')
                            ->columns(2)
                            ->schema([
                                TextInput::make('step')
                                    ->label('Step Title')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('detail')
                                    ->label('Step Detail')
                                    ->rows(2)
                                    ->required(),
                            ])
                            ->addActionLabel('Add process step')
                            ->defaultItems(1)
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO / Meta Information')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta Title')
                            ->maxLength(255),
                        TextInput::make('meta_keywords')
                            ->label('Meta Keywords')
                            ->placeholder('keyword1, keyword2, keyword3')
                            ->maxLength(500),
                        Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
