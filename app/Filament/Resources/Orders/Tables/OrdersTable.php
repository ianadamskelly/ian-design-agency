<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Actions\MarkOrderAsPaidAction;
use App\Actions\MarkOrderAsRefundedAction;
use App\Actions\ResendDownloadLinksAction;
use App\Actions\VerifySifaloPayOrderAction;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')->searchable()->sortable(),
                TextColumn::make('customer.name')->label('Customer')->searchable(),
                TextColumn::make('total')->money('USD')->sortable(),
                TextColumn::make('payment_status')->badge()->sortable(),
                TextColumn::make('payment_method')->badge()->sortable(),
                TextColumn::make('payment_reference')->searchable()->toggleable(),
                TextColumn::make('payment_proof_original_name')->label('Proof')->searchable()->toggleable(),
                IconColumn::make('payment_proof_path')->label('Proof uploaded')->boolean(),
                TextColumn::make('payment_submitted_at')->dateTime()->sortable(),
                TextColumn::make('sifalopay_status')->badge()->sortable(),
                TextColumn::make('sifalopay_sid')->label('Sifalo SID')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('fulfillment_status')->badge()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->options([
                        'manual' => 'Manual',
                        'sifalopay' => 'Sifalopay',
                    ]),
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                SelectFilter::make('fulfillment_status')
                    ->options([
                        'pending' => 'Pending',
                        'fulfilled' => 'Fulfilled',
                    ]),
                Filter::make('manual_proof_submitted')
                    ->label('Manual proof submitted')
                    ->query(fn (Builder $query): Builder => $query
                        ->where('payment_method', 'manual')
                        ->whereNotNull('payment_proof_path')
                        ->where('payment_status', 'pending')),
                Filter::make('sifalopay_needs_verification')
                    ->label('Sifalopay needs verification')
                    ->query(fn (Builder $query): Builder => $query
                        ->where('payment_method', 'sifalopay')
                        ->where('payment_status', 'pending')),
            ])
            ->recordActions([
                Action::make('confirm_manual_payment')
                    ->label('Confirm manual payment')
                    ->visible(fn (Order $record): bool => $record->payment_method === 'manual' && $record->payment_status !== 'paid' && filled($record->payment_proof_path))
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(MarkOrderAsPaidAction::class)->execute($record)),
                Action::make('mark_paid')
                    ->label('Mark paid')
                    ->visible(fn (Order $record): bool => $record->payment_method !== 'manual' && $record->payment_status !== 'paid')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(MarkOrderAsPaidAction::class)->execute($record)),
                Action::make('verify_sifalopay')
                    ->label('Verify Sifalopay')
                    ->visible(fn (Order $record): bool => $record->payment_method === 'sifalopay' && $record->payment_status !== 'paid')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(VerifySifaloPayOrderAction::class)->execute($record)),
                Action::make('resend_downloads')
                    ->label('Resend downloads')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'paid' && $record->downloads()->exists())
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(ResendDownloadLinksAction::class)->execute($record)),
                Action::make('mark_refunded')
                    ->label('Mark refunded')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'paid')
                    ->requiresConfirmation()
                    ->action(fn (Order $record) => app(MarkOrderAsRefundedAction::class)->execute($record)),
                Action::make('open_payment_proof')
                    ->label('Open proof')
                    ->visible(fn (Order $record): bool => filled($record->payment_proof_path))
                    ->url(fn (Order $record): string => Storage::disk('public')->url($record->payment_proof_path))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
