<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Models\Project;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('due_at')
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('customer.name')->label('Customer')->searchable(),
                TextColumn::make('lead.name')->label('Lead')->searchable(),
                TextColumn::make('project_type')->searchable()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('due_at')->date()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Project::STATUSES),
                Filter::make('overdue')
                    ->query(fn (Builder $query): Builder => $query
                        ->open()
                        ->whereNotNull('due_at')
                        ->whereDate('due_at', '<', now()->toDateString())),
                Filter::make('open')
                    ->query(fn (Builder $query): Builder => $query->open()),
            ])
            ->recordActions([
                Action::make('start')
                    ->label('Start')
                    ->visible(fn (Project $record): bool => $record->status === 'planned')
                    ->action(fn (Project $record) => $record->update([
                        'status' => 'in_progress',
                        'starts_at' => $record->starts_at ?: now()->toDateString(),
                    ])),
                Action::make('waiting_on_client')
                    ->label('Waiting on client')
                    ->visible(fn (Project $record): bool => in_array($record->status, ['planned', 'in_progress'], true))
                    ->action(fn (Project $record) => $record->update(['status' => 'waiting_on_client'])),
                Action::make('mark_delivered')
                    ->label('Mark delivered')
                    ->visible(fn (Project $record): bool => ! in_array($record->status, ['delivered', 'completed', 'cancelled'], true))
                    ->action(fn (Project $record) => $record->update(['status' => 'delivered'])),
                Action::make('complete')
                    ->label('Complete')
                    ->visible(fn (Project $record): bool => $record->status !== 'completed')
                    ->requiresConfirmation()
                    ->action(fn (Project $record) => $record->update([
                        'status' => 'completed',
                        'completed_at' => now()->toDateString(),
                    ])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
