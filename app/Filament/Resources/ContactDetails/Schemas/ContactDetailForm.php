<?php

namespace App\Filament\Resources\ContactDetails\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Details Header')
                    ->description('Heading and intro text shown on the Contact Us page.')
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

                Section::make('Address, Phone & Email')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('address')
                            ->label('Office Address')
                            ->rows(2)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->label('Phone Display Text')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone_href')
                            ->label('Phone Link (e.g. tel:07559904333)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('phone_2')
                            ->label('Secondary Phone Display Text')
                            ->maxLength(255),
                        TextInput::make('phone_2_href')
                            ->label('Secondary Phone Link (e.g. tel:07559904333)')
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Enquiries Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Section::make('Office Image')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('office_image')
                            ->label('Office Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('contact')
                            ->visibility('public')
                            ->columnSpanFull(),
                        TextInput::make('office_image_alt')
                            ->label('Image Alt Text')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
