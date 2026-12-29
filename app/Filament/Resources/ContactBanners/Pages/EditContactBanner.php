<?php

namespace App\Filament\Resources\ContactBanners\Pages;

use App\Filament\Resources\ContactBanners\ContactBannerResource;
use Filament\Resources\Pages\EditRecord;

class EditContactBanner extends EditRecord
{
    protected static string $resource = ContactBannerResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
