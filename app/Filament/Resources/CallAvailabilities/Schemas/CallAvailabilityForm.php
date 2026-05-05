<?php

namespace App\Filament\Resources\CallAvailabilities\Schemas;

use App\Models\CallAvailability;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CallAvailabilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Availability Window')
                    ->schema([
                        TextInput::make('label')->maxLength(255),
                        Select::make('weekday')
                            ->required()
                            ->options(CallAvailability::WEEKDAYS),
                        TimePicker::make('starts_at')->required()->seconds(false),
                        TimePicker::make('ends_at')->required()->seconds(false),
                        TextInput::make('slot_minutes')->required()->numeric()->default(30)->minValue(15),
                        TextInput::make('buffer_minutes')->required()->numeric()->default(15)->minValue(0),
                        Toggle::make('is_active')->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
