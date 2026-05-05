<?php

namespace App\Filament\Resources\FormSubmissions\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FormSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Submission')
                    ->schema([
                        TextInput::make('form_name')->required()->maxLength(255),
                        TextInput::make('name')->maxLength(255),
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->maxLength(255),
                        TextInput::make('source_url')->maxLength(255)->columnSpanFull(),
                        Select::make('status')
                            ->required()
                            ->default('new')
                            ->options([
                                'new' => 'New',
                                'reviewed' => 'Reviewed',
                                'converted' => 'Converted',
                                'archived' => 'Archived',
                            ]),
                        KeyValue::make('payload')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
