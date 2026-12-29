<?php

namespace App\Filament\Resources\OptimusStories\Pages;

use App\Filament\Resources\OptimusStories\OptimusStoryResource;
use Filament\Resources\Pages\EditRecord;

class EditOptimusStory extends EditRecord
{
    protected static string $resource = OptimusStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
