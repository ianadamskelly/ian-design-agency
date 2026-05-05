<?php

namespace App\Filament\Resources\CallAvailabilities\Pages;

use App\Filament\Resources\CallAvailabilities\CallAvailabilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCallAvailabilities extends ListRecords
{
    protected static string $resource = CallAvailabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
