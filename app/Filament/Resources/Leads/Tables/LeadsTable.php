<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Actions\CreateCustomerFromLeadAction;
use App\Actions\CreateProjectFromLeadAction;
use App\Models\Lead;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('organization_name')->searchable()->sortable(),
                TextColumn::make('service_interest')->searchable()->sortable(),
                TextColumn::make('priority')->badge()->sortable(),
                TextColumn::make('source')->badge()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('assignedUser.name')->label('Owner')->sortable(),
                TextColumn::make('follow_up_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Lead::STATUSES),
                SelectFilter::make('priority')->options(Lead::PRIORITIES),
                SelectFilter::make('assigned_to')->relationship('assignedUser', 'name')->label('Owner'),
                SelectFilter::make('source'),
                Filter::make('due_follow_up')
                    ->label('Due follow-up')
                    ->query(fn (Builder $query): Builder => $query->dueForFollowUp()),
                Filter::make('my_leads')
                    ->label('Assigned to me')
                    ->query(fn (Builder $query): Builder => $query->where('assigned_to', auth()->id())),
            ])
            ->recordActions([
                Action::make('assign_to_me')
                    ->label('Assign to me')
                    ->visible(fn (Lead $record): bool => $record->assigned_to !== auth()->id() && auth()->user()?->can('update', $record))
                    ->action(function (Lead $record): void {
                        $record->update(['assigned_to' => auth()->id()]);
                        self::note($record, 'note', 'Lead assigned to '.auth()->user()?->name.'.');
                    }),
                Action::make('mark_contacted')
                    ->label('Mark contacted')
                    ->visible(fn (Lead $record): bool => $record->status !== 'contacted' && auth()->user()?->can('update', $record))
                    ->action(fn (Lead $record) => self::markStatus($record, 'contacted', ['last_contacted_at' => now()])),
                Action::make('mark_qualified')
                    ->label('Mark qualified')
                    ->visible(fn (Lead $record): bool => $record->status !== 'qualified' && auth()->user()?->can('update', $record))
                    ->action(fn (Lead $record) => self::markStatus($record, 'qualified')),
                Action::make('mark_proposal_sent')
                    ->label('Mark proposal sent')
                    ->visible(fn (Lead $record): bool => $record->status !== 'proposal_sent' && auth()->user()?->can('update', $record))
                    ->action(fn (Lead $record) => self::markStatus($record, 'proposal_sent')),
                Action::make('mark_won')
                    ->label('Mark won')
                    ->visible(fn (Lead $record): bool => $record->status !== 'won' && auth()->user()?->can('update', $record))
                    ->action(fn (Lead $record) => self::markStatus($record, 'won', ['converted_at' => now(), 'follow_up_completed_at' => now()])),
                Action::make('follow_up_later')
                    ->label('Schedule follow-up')
                    ->visible(fn (Lead $record): bool => auth()->user()?->can('update', $record))
                    ->form([
                        DateTimePicker::make('follow_up_at')->required()->default(fn (Lead $record) => $record->follow_up_at ?: now()->addWeek()),
                        Select::make('follow_up_channel')->options(Lead::FOLLOW_UP_CHANNELS)->required()->default('whatsapp'),
                        Textarea::make('follow_up_reason')->required(),
                    ])
                    ->action(function (Lead $record, array $data): void {
                        $record->update([
                            'status' => 'follow_up_later',
                            'follow_up_at' => $data['follow_up_at'],
                            'follow_up_channel' => $data['follow_up_channel'],
                            'follow_up_reason' => $data['follow_up_reason'],
                            'follow_up_completed_at' => null,
                        ]);

                        self::note($record, 'reminder', 'Follow-up scheduled for '.$record->follow_up_at?->format('M j, Y g:i A').': '.$data['follow_up_reason']);
                    }),
                Action::make('complete_follow_up')
                    ->label('Complete follow-up')
                    ->visible(fn (Lead $record): bool => filled($record->follow_up_at) && blank($record->follow_up_completed_at) && auth()->user()?->can('update', $record))
                    ->form([
                        Textarea::make('outcome')->required(),
                    ])
                    ->action(function (Lead $record, array $data): void {
                        $record->update([
                            'follow_up_completed_at' => now(),
                            'last_contacted_at' => now(),
                        ]);

                        self::note($record, 'note', 'Follow-up completed.', $data['outcome']);
                    }),
                Action::make('mark_lost')
                    ->label('Mark lost')
                    ->visible(fn (Lead $record): bool => $record->status !== 'lost' && auth()->user()?->can('update', $record))
                    ->requiresConfirmation()
                    ->action(fn (Lead $record) => self::markStatus($record, 'lost', ['follow_up_completed_at' => now()])),
                Action::make('convert_to_customer')
                    ->label('Convert to customer')
                    ->visible(fn (Lead $record): bool => filled($record->email) && auth()->user()?->can('update', $record))
                    ->requiresConfirmation()
                    ->action(fn (Lead $record) => app(CreateCustomerFromLeadAction::class)->execute($record)),
                Action::make('create_project')
                    ->label('Create project')
                    ->visible(fn (Lead $record): bool => $record->projects()->doesntExist() && auth()->user()?->can('update', $record))
                    ->requiresConfirmation()
                    ->action(fn (Lead $record) => app(CreateProjectFromLeadAction::class)->execute($record)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function markStatus(Lead $record, string $status, array $extra = []): void
    {
        $oldStatus = $record->status;
        $record->update(['status' => $status, ...$extra]);

        self::note($record, 'status_change', 'Status changed from '.(Lead::STATUSES[$oldStatus] ?? $oldStatus).' to '.(Lead::STATUSES[$status] ?? $status).'.');
    }

    private static function note(Lead $record, string $type, string $note, ?string $outcome = null): void
    {
        $record->notes()->create([
            'user_id' => auth()->id(),
            'type' => $type,
            'note' => $note,
            'outcome' => $outcome,
        ]);
    }
}
