<?php

namespace App\Filament\Resources\CallBookings\Schemas;

use App\Models\CallBooking;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CallBookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Call')
                    ->schema([
                        Select::make('lead_id')->relationship('lead', 'name')->searchable()->preload(),
                        DateTimePicker::make('scheduled_at')->required(),
                        TextInput::make('duration_minutes')->required()->numeric()->default(30),
                        TextInput::make('timezone')->required()->default(config('app.timezone')),
                        Select::make('status')->required()->default('scheduled')->options(CallBooking::STATUSES),
                        DateTimePicker::make('cancelled_at'),
                        Textarea::make('admin_notes')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
