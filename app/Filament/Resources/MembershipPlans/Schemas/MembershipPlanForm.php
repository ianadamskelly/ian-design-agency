<?php

namespace App\Filament\Resources\MembershipPlans\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MembershipPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Membership plan')
                ->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Textarea::make('description')->columnSpanFull(),
                    TextInput::make('price')->numeric(),
                    TextInput::make('currency')->required()->default('USD')->maxLength(3),
                    Toggle::make('is_active')->default(true),
                ])
                ->columns(2),
        ]);
    }
}
