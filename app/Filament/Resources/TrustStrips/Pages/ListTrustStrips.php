<?php

namespace App\Filament\Resources\TrustStrips\Pages;

use App\Filament\Resources\TrustStrips\TrustStripResource;
use Filament\Resources\Pages\ListRecords;

class ListTrustStrips extends ListRecords
{
    protected static string $resource = TrustStripResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
