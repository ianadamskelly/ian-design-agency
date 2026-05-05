<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use App\Actions\ResendDownloadLinksAction;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';

    protected static ?string $title = 'Orders';

    public function form(Schema $schema): Schema
    {
        return $schema;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')->searchable()->sortable(),
                TextColumn::make('total')->money('USD')->sortable(),
                TextColumn::make('payment_method')->badge()->sortable(),
                TextColumn::make('payment_status')->badge()->sortable(),
                TextColumn::make('fulfillment_status')->badge()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                Action::make('open_order')
                    ->label('Open order')
                    ->url(fn (Order $record): string => OrderResource::getUrl('edit', ['record' => $record])),
                Action::make('resend_downloads')
                    ->label('Resend downloads')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'paid' && $record->downloads()->exists())
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(ResendDownloadLinksAction::class)->execute($record)),
                EditAction::make(),
            ]);
    }
}
