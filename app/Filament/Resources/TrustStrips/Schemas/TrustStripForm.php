<?php

namespace App\Filament\Resources\TrustStrips\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrustStripForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Section Heading & Background')
                    ->description('Heading and background image for the "Behind every valid claim is a trusted investigation." banner.')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('heading')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Background Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('banners')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('image_alt')
                            ->label('Image Alt Text')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Section::make('Highlight Cards')
                    ->description('Two highlight cards displayed below the heading.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('card_1_title')
                            ->label('Left Card Title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('card_2_title')
                            ->label('Right Card Title')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('card_1_description')
                            ->label('Left Card Description')
                            ->rows(3)
                            ->required(),
                        Textarea::make('card_2_description')
                            ->label('Right Card Description')
                            ->rows(3)
                            ->required(),
                    ]),
            ]);
    }
}
