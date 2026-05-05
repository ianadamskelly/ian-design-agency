<?php

namespace App\Filament\Resources\AiTools\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AiToolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('AI tool')
                ->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Textarea::make('description')->columnSpanFull(),
                    Select::make('tool_type')->required()->default('brand_brief')->options([
                        'brand_brief' => 'Brand brief',
                        'content_ideas' => 'Content ideas',
                    ]),
                    TextInput::make('daily_limit')->numeric()->default(5),
                    Toggle::make('requires_membership'),
                    Toggle::make('is_active')->default(true),
                    KeyValue::make('input_schema')->columnSpanFull(),
                    Textarea::make('prompt_template')->rows(6)->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
