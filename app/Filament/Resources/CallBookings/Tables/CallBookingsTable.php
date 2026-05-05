<?php

namespace App\Filament\Resources\CallBookings\Tables;

use App\Models\CallBooking;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CallBookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('scheduled_at')
            ->columns([
                TextColumn::make('scheduled_at')->dateTime()->sortable(),
                TextColumn::make('lead.name')->label('Lead')->searchable(),
                TextColumn::make('lead.phone')->label('WhatsApp')->searchable(),
                TextColumn::make('duration_minutes')->suffix(' min'),
                TextColumn::make('status')->badge()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(CallBooking::STATUSES),
            ])
            ->recordActions([
                Action::make('complete')
                    ->visible(fn (CallBooking $record): bool => $record->status === 'scheduled')
                    ->action(function (CallBooking $record): void {
                        $record->update(['status' => 'completed']);
                        $record->lead?->update([
                            'status' => 'contacted',
                            'last_contacted_at' => now(),
                            'follow_up_completed_at' => $record->lead?->follow_up_at && $record->lead->follow_up_at->lte(now()) ? now() : $record->lead?->follow_up_completed_at,
                        ]);
                        $record->lead?->notes()->create([
                            'user_id' => auth()->id(),
                            'type' => 'meeting',
                            'note' => 'Strategy call completed for '.$record->scheduled_at->format('M j, Y g:i A').'.',
                        ]);
                    }),
                Action::make('cancel')
                    ->visible(fn (CallBooking $record): bool => $record->status === 'scheduled')
                    ->requiresConfirmation()
                    ->action(function (CallBooking $record): void {
                        $record->update(['status' => 'cancelled', 'cancelled_at' => now()]);
                        $record->lead?->notes()->create([
                            'user_id' => auth()->id(),
                            'type' => 'note',
                            'note' => 'Strategy call cancelled for '.$record->scheduled_at->format('M j, Y g:i A').'.',
                        ]);
                    }),
                Action::make('no_show')
                    ->label('No show')
                    ->visible(fn (CallBooking $record): bool => $record->status === 'scheduled' && $record->scheduled_at->isPast())
                    ->requiresConfirmation()
                    ->action(function (CallBooking $record): void {
                        $record->update(['status' => 'no_show']);
                        $record->lead?->update([
                            'status' => 'follow_up_later',
                            'follow_up_at' => now()->addDay(),
                            'follow_up_channel' => 'whatsapp',
                            'follow_up_reason' => 'Follow up after missed strategy call.',
                            'follow_up_completed_at' => null,
                        ]);
                        $record->lead?->notes()->create([
                            'user_id' => auth()->id(),
                            'type' => 'reminder',
                            'note' => 'Client missed the scheduled strategy call. Follow-up set for tomorrow.',
                        ]);
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
