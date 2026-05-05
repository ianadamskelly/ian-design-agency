<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('email')->required()->email()->unique(ignoreRecord: true)->maxLength(255),
                        TextInput::make('phone')->maxLength(255),
                        Select::make('role')
                            ->required()
                            ->default('editor')
                            ->options([
                                'super_admin' => 'Super Admin',
                                'admin' => 'Admin',
                                'editor' => 'Editor',
                                'sales' => 'Sales',
                            ]),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->maxLength(255),
                        Toggle::make('is_active')->default(true),
                    ])
                    ->columns(2),
                Section::make('Access')
                    ->schema([
                        TextInput::make('last_login_at')->disabled(),
                    ]),
            ]);
    }
}
