<?php

namespace App\Filament\Resources\CallBookings\Pages;

use App\Filament\Resources\CallBookings\CallBookingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCallBooking extends EditRecord
{
    protected static string $resource = CallBookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
