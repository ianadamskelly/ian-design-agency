<?php

namespace App\Filament\Resources\Memberships\Schemas;

use App\Models\Membership;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MembershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Membership access')
                ->schema([
                    Select::make('customer_id')->relationship('customer', 'name')->required()->searchable()->preload(),
                    Select::make('membership_plan_id')->relationship('plan', 'name')->required()->searchable()->preload(),
                    Select::make('status')->required()->default('active')->options(Membership::STATUSES),
                    DateTimePicker::make('starts_at'),
                    DateTimePicker::make('ends_at'),
                    Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
