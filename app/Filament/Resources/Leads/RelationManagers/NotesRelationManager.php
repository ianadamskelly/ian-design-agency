<?php

namespace App\Filament\Resources\Leads\RelationManagers;

use App\Models\LeadNote;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NotesRelationManager extends RelationManager
{
    protected static string $relationship = 'notes';

    protected static ?string $title = 'Timeline';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->required()
                    ->default('note')
                    ->options(LeadNote::TYPES),
                Textarea::make('note')->required()->columnSpanFull(),
                Textarea::make('outcome')->columnSpanFull(),
                DateTimePicker::make('remind_at'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('user.name')->label('By')->placeholder('System'),
                TextColumn::make('note')->wrap()->limit(120)->searchable(),
                TextColumn::make('outcome')->wrap()->limit(80),
                TextColumn::make('remind_at')->dateTime()->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add timeline note')
                    ->mutateDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
