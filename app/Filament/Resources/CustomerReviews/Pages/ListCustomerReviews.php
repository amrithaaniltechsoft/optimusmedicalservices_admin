<?php

namespace App\Filament\Resources\CustomerReviews\Pages;

use App\Filament\Resources\CustomerReviews\CustomerReviewResource;
use App\Filament\Resources\CustomerReviews\Widgets\ClientLogosWidget;
use App\Models\ClientLogo;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListCustomerReviews extends ListRecords
{
    protected static string $resource = CustomerReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('addLogo')
                ->label('Add Logo')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('gray')
                ->modalHeading('Add Client Logo')
                ->modalSubmitActionLabel('Save Logo')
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
                ])
                ->action(function (array $data): void {
                    ClientLogo::create([
                        'name' => $data['name'] ?? null,
                        'image' => $data['image'],
                    ]);

                    $this->dispatch('client-logo-added');

                    Notification::make()
                        ->title('Client logo added')
                        ->success()
                        ->send();
                }),
            CreateAction::make(),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ClientLogosWidget::class,
        ];
    }
}
