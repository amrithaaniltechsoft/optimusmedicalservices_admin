<?php

namespace App\Filament\Resources\ContactBanners\Pages;

use App\Filament\Resources\ContactBanners\ContactBannerResource;
use Filament\Resources\Pages\ListRecords;

class ListContactBanners extends ListRecords
{
    protected static string $resource = ContactBannerResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
