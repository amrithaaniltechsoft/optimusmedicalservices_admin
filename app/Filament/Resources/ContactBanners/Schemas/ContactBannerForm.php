<?php

namespace App\Filament\Resources\ContactBanners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactBannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Conversation Banner Content')
                    ->description('Text for the "Let\'s start a conversation" section.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('eyebrow')
                            ->label('Section Eyebrow')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('heading')
                            ->label('Heading')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                    ]),

                Section::make('Banner Image')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('cta')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('image_alt')
                            ->label('Image Alt Text')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
