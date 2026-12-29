<?php

namespace App\Filament\Resources\BannerImages\Pages;

use App\Filament\Resources\BannerImages\BannerImageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBannerImage extends CreateRecord
{
    protected static string $resource = BannerImageResource::class;
}
