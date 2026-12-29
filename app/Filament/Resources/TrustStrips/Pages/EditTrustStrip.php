<?php

namespace App\Filament\Resources\TrustStrips\Pages;

use App\Filament\Resources\TrustStrips\TrustStripResource;
use Filament\Resources\Pages\EditRecord;

class EditTrustStrip extends EditRecord
{
    protected static string $resource = TrustStripResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
