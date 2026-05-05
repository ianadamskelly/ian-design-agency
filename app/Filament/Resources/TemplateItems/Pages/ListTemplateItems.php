<?php

namespace App\Filament\Resources\TemplateItems\Pages;

use App\Filament\Resources\TemplateItems\TemplateItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTemplateItems extends ListRecords
{
    protected static string $resource = TemplateItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
