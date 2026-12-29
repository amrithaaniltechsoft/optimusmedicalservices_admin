<?php

namespace App\Filament\Resources\OptimusStories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptimusStoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_1')
                    ->label('Image')
                    ->disk('public')
                    ->imageHeight(56),
                TextColumn::make('eyebrow')
                    ->label('Eyebrow')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Heading')
                    ->limit(50)
                    ->wrap(),
                TextColumn::make('foundation_year')
                    ->label('Year'),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
