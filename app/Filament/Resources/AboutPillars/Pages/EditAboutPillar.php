<?php

namespace App\Filament\Resources\AboutPillars\Pages;

use App\Filament\Resources\AboutPillars\AboutPillarResource;
use Filament\Resources\Pages\EditRecord;

class EditAboutPillar extends EditRecord
{
    protected static string $resource = AboutPillarResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
