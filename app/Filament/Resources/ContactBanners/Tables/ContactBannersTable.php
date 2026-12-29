<?php

namespace App\Filament\Resources\ContactBanners\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContactBannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->imageHeight(56),
                TextColumn::make('eyebrow')
                    ->label('Eyebrow')
                    ->searchable(),
                TextColumn::make('heading')
                    ->label('Heading')
                    ->limit(50)
                    ->wrap(),
                TextColumn::make('button_label')
                    ->label('Button'),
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
