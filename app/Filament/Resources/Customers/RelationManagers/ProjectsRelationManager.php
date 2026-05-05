<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectsRelationManager extends RelationManager
{
    protected static string $relationship = 'projects';

    protected static ?string $title = 'Projects';

    public function form(Schema $schema): Schema
    {
        return $schema;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('due_at')
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('project_type')->searchable()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('due_at')->date()->sortable(),
                TextColumn::make('completed_at')->date()->sortable(),
            ])
            ->recordActions([
                Action::make('open_project')
                    ->label('Open project')
                    ->url(fn (Project $record): string => ProjectResource::getUrl('edit', ['record' => $record])),
                EditAction::make(),
            ]);
    }
}
