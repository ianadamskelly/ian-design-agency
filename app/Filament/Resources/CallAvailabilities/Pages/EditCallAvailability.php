<?php

namespace App\Filament\Resources\CallAvailabilities\Pages;

use App\Filament\Resources\CallAvailabilities\CallAvailabilityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCallAvailability extends EditRecord
{
    protected static string $resource = CallAvailabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
