<?php

namespace App\Filament\Resources\CallBookings\Pages;

use App\Filament\Resources\CallBookings\CallBookingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCallBooking extends CreateRecord
{
    protected static string $resource = CallBookingResource::class;
}
