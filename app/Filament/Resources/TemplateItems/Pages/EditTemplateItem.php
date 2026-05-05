<?php

namespace App\Filament\Resources\TemplateItems\Pages;

use App\Filament\Resources\TemplateItems\TemplateItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTemplateItem extends EditRecord
{
    protected static string $resource = TemplateItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
