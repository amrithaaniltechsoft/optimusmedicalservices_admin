<?php

namespace App\Filament\Resources\ContactDetails\Pages;

use App\Filament\Resources\ContactDetails\ContactDetailResource;
use Filament\Resources\Pages\EditRecord;

class EditContactDetail extends EditRecord
{
    protected static string $resource = ContactDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
