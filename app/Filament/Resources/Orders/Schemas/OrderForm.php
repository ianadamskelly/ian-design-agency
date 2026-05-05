<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->schema([
                        TextInput::make('order_number')->required()->maxLength(255),
                        Select::make('customer_id')->relationship('customer', 'name')->preload(),
                        Select::make('lead_id')->relationship('lead', 'name')->preload(),
                        TextInput::make('subtotal')->required()->numeric(),
                        TextInput::make('discount_total')->required()->numeric()->default(0),
                        TextInput::make('total')->required()->numeric(),
                        TextInput::make('currency')->required()->default('USD')->maxLength(3),
                        Select::make('payment_method')
                            ->options([
                                'manual' => 'Manual',
                                'sifalopay' => 'Sifalopay',
                            ]),
                        Select::make('payment_status')
                            ->required()
                            ->default('pending')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ]),
                        Select::make('fulfillment_status')
                            ->required()
                            ->default('pending')
                            ->options([
                                'pending' => 'Pending',
                                'fulfilled' => 'Fulfilled',
                            ]),
                        TextInput::make('payment_reference')->maxLength(255),
                        TextInput::make('payment_proof_original_name')->label('Payment proof file')->disabled(),
                        TextInput::make('sifalopay_sid')->label('Sifalopay SID')->maxLength(255),
                        TextInput::make('sifalopay_status')->maxLength(255),
                        DateTimePicker::make('payment_submitted_at'),
                        DateTimePicker::make('sifalopay_verified_at'),
                        DateTimePicker::make('paid_at'),
                        Textarea::make('notes')->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }
}
