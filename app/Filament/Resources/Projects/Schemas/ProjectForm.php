<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Project;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Project')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('project_type')->maxLength(255),
                        Select::make('status')
                            ->required()
                            ->default('planned')
                            ->options(Project::STATUSES),
                        TextInput::make('budget_range')->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Relationships')
                    ->schema([
                        Select::make('lead_id')->relationship('lead', 'name')->searchable()->preload(),
                        Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload(),
                    ])
                    ->columns(2),
                Section::make('Delivery')
                    ->schema([
                        DatePicker::make('starts_at'),
                        DatePicker::make('due_at'),
                        DatePicker::make('completed_at'),
                        TextInput::make('delivery_link')->url()->maxLength(255),
                        Textarea::make('notes')->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }
}
