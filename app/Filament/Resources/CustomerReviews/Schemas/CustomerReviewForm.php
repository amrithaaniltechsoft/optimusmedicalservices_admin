<?php

namespace App\Filament\Resources\CustomerReviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Review Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('person')
                            ->label('Reviewer Name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('company')
                            ->label('Company / Organization')
                            ->required()
                            ->maxLength(255),
                        Select::make('rating')
                            ->label('Rating')
                            ->options([
                                5 => '5 Stars',
                                4 => '4 Stars',
                                3 => '3 Stars',
                                2 => '2 Stars',
                                1 => '1 Star',
                            ])
                            ->default(5)
                            ->required(),
                        Textarea::make('quote')
                            ->label('Review Quote')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
