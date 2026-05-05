<?php

namespace App\Filament\Resources\ReferralProfiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReferralProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Referral profile')
                ->schema([
                    Select::make('customer_id')->relationship('customer', 'name')->required()->searchable()->preload(),
                    TextInput::make('code')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Select::make('status')->required()->default('active')->options([
                        'active' => 'Active',
                        'paused' => 'Paused',
                    ]),
                    TextInput::make('reward_percent')->numeric()->minValue(1)->maxValue(100)->default(10),
                ])
                ->columns(2),
        ]);
    }
}
