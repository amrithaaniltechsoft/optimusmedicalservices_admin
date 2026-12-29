<?php

namespace App\Filament\Resources\BannerImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Banner Content')
                    ->description('Text displayed over the home page hero banner.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Label')
                            ->default('Home Banner')
                            ->maxLength(255),
                        TextInput::make('kicker')
                            ->label('Subtitle / Eyebrow')
                            ->default('Optimus Medical Services')
                            ->maxLength(255),
                        TextInput::make('heading')
                            ->label('Heading')
                            ->default('Your Trusted Partner in Claims Verification.')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->default('Investigating. Protecting. Delivering Truth. We specialize in health insurance medical claim investigations, bringing accuracy, integrity and transparency to every verification.')
                            ->columnSpanFull(),
                    ]),

                Section::make('Banner Image')
                    ->description('Upload the hero banner image shown on the home page.')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Banner Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('banners')
                            ->visibility('public')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('alt_text')
                            ->label('Image Alt Text')
                            ->default('Medical claims verification and healthcare investigation')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
