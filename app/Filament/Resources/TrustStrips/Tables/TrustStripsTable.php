<?php

namespace App\Filament\Resources\TrustStrips\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrustStripsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->imageHeight(56),
                TextColumn::make('heading')
                    ->label('Heading')
                    ->limit(55)
                    ->wrap(),
                TextColumn::make('card_1_title')
                    ->label('Left Card')
                    ->limit(30),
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
