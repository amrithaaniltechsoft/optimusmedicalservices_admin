<?php

namespace App\Filament\Resources\NewsEvents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Article Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('category')
                            ->maxLength(255),
                        DatePicker::make('published_date')
                            ->label('Date')
                            ->displayFormat('d M Y'),
                        Textarea::make('excerpt')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Featured Image')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Image')
                            ->image()
                            ->disk('public')
                            ->directory('news-events')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),

                Section::make('Content & Key Takeaways')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('paragraphs')
                            ->simple(
                                Textarea::make('paragraph')
                                    ->rows(3)
                                    ->required(),
                            )
                            ->addActionLabel('Add paragraph')
                            ->defaultItems(1)
                            ->columnSpanFull(),
                        TextInput::make('key_takeaways_heading')
                            ->label('Key Takeaways Heading')
                            ->default('What this means for claims verification')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Repeater::make('key_takeaways')
                            ->label('Key Takeaways')
                            ->simple(
                                TextInput::make('takeaway')
                                    ->required(),
                            )
                            ->addActionLabel('Add key takeaway')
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
