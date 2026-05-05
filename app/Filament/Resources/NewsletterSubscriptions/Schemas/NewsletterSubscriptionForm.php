<?php

namespace App\Filament\Resources\NewsletterSubscriptions\Schemas;

use App\Models\NewsletterSubscription;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsletterSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subscriber')
                    ->schema([
                        TextInput::make('email')->required()->email()->unique(ignoreRecord: true)->maxLength(255),
                        TextInput::make('name')->maxLength(255),
                        TextInput::make('phone')->maxLength(255),
                        TextInput::make('source')->maxLength(255),
                        Select::make('status')->required()->default('subscribed')->options(NewsletterSubscription::STATUSES),
                        DateTimePicker::make('subscribed_at'),
                        DateTimePicker::make('unsubscribed_at'),
                    ])
                    ->columns(2),
            ]);
    }
}
