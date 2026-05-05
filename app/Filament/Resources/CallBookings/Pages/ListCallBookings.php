<?php

namespace App\Filament\Resources\CallBookings\Pages;

use App\Filament\Resources\CallBookings\CallBookingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCallBookings extends ListRecords
{
    protected static string $resource = CallBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
