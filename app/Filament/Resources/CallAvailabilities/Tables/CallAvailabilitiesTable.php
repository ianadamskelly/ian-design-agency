<?php

namespace App\Filament\Resources\CallAvailabilities\Tables;

use App\Models\CallAvailability;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CallAvailabilitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')->searchable(),
                TextColumn::make('weekday')
                    ->formatStateUsing(fn (int $state): string => CallAvailability::WEEKDAYS[$state] ?? 'Unknown')
                    ->sortable(),
                TextColumn::make('starts_at')->time(),
                TextColumn::make('ends_at')->time(),
                TextColumn::make('slot_minutes')->suffix(' min'),
                TextColumn::make('buffer_minutes')->suffix(' min'),
                IconColumn::make('is_active')->boolean(),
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
