<?php

namespace App\Filament\Resources\CompanyScales\Pages;

use App\Filament\Resources\CompanyScales\CompanyScaleResource;
use Filament\Resources\Pages\ListRecords;

class ListCompanyScales extends ListRecords
{
    protected static string $resource = CompanyScaleResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
