<?php

namespace App\Filament\Resources\CustomerReviews\Widgets;

use App\Models\ClientLogo;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Livewire\Attributes\On;

class ClientLogosWidget extends TableWidget
{
    protected static bool $isDiscovered = false;

    protected static ?bool $isLazyLoaded = false;

    protected int | string | array $columnSpan = 'full';

    #[On('client-logo-added')]
    public function refreshLogos(): void
    {
        // Triggers a Livewire re-render when a new logo is added from the page header action.
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ClientLogo::query()->latest('id'))
            ->heading('Client Logos')
            ->columns([
                ImageColumn::make('image')
                    ->label('Logo')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name')
                    ->label('Client Name')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Client Logo Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('client-logos')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('name')
                            ->label('Client Name (Optional)')
                            ->maxLength(255),
                    ]),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
