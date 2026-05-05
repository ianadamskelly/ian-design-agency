<?php

namespace App\Filament\Resources\ReferralRewards\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReferralRewardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('referralProfile.code')->label('Code')->searchable()->sortable(),
                TextColumn::make('beneficiary.name')->searchable()->sortable(),
                TextColumn::make('beneficiary_type')->badge()->sortable(),
                TextColumn::make('discount_percent')->suffix('%')->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('sourceOrder.order_number')->label('Order')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'approved' => 'Approved',
                    'redeemed' => 'Redeemed',
                    'void' => 'Void',
                ]),
                SelectFilter::make('beneficiary_type')->options([
                    'referrer' => 'Referrer',
                    'referred' => 'Referred client',
                ]),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
