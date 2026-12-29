<?php

namespace App\Filament\Resources\PageHeroes\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageHeroesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Banner')
                    ->disk('public')
                    ->imageHeight(56),
                TextColumn::make('page_name')
                    ->label('Page')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Heading')
                    ->limit(50)
                    ->wrap(),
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
