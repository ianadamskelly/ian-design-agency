<?php

namespace App\Filament\Resources\ReferralRewards\Schemas;

use App\Models\ReferralReward;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReferralRewardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Referral reward')
                ->schema([
                    Select::make('referral_profile_id')->relationship('referralProfile', 'code')->required()->searchable()->preload(),
                    Select::make('beneficiary_customer_id')->relationship('beneficiary', 'name')->searchable()->preload(),
                    Select::make('source_order_id')->relationship('sourceOrder', 'order_number')->searchable()->preload(),
                    Select::make('beneficiary_type')->required()->options([
                        'referrer' => 'Referrer',
                        'referred' => 'Referred client',
                    ]),
                    TextInput::make('discount_percent')->numeric()->minValue(1)->maxValue(100)->default(10),
                    Select::make('status')->required()->default('pending')->options(ReferralReward::STATUSES),
                    DateTimePicker::make('redeemed_at'),
                    Textarea::make('notes')->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
