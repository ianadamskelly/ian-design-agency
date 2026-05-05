<?php

namespace App\Filament\Resources\ReferralEvents\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReferralEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('referralProfile.code')->label('Code')->searchable()->sortable(),
                TextColumn::make('event_type')->badge()->sortable(),
                TextColumn::make('lead.name')->label('Lead')->searchable(),
                TextColumn::make('order.order_number')->label('Order')->searchable(),
                TextColumn::make('referredCustomer.name')->label('Referred customer')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_type')->options([
                    'lead_created' => 'Lead created',
                    'order_created' => 'Order created',
                    'order_paid' => 'Order paid',
                ]),
            ]);
    }
}
