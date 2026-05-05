<?php

namespace App\Filament\Resources\NewsletterSubscriptions\Tables;

use App\Models\NewsletterSubscription;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsletterSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('source')->badge()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('subscribed_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(NewsletterSubscription::STATUSES),
                SelectFilter::make('source'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
