<?php

namespace App\Filament\Resources\AboutPillars\Tables;

use App\Models\AboutPillar;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AboutPillarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('section_title')
                    ->label('Section')
                    ->searchable(),
                TextColumn::make('pillars_summary')
                    ->label('Pillars')
                    ->state(fn (AboutPillar $record): string => collect($record->pillars ?? [])
                        ->pluck('title')
                        ->filter()
                        ->implode(' · '))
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
