<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('FAQ')
                    ->schema([
                        Select::make('faqable_type')
                            ->options([
                                'App\\Models\\Service' => 'Service',
                                'App\\Models\\Package' => 'Package',
                                'App\\Models\\CaseStudy' => 'Case Study',
                            ]),
                        TextInput::make('faqable_id')->numeric(),
                        TextInput::make('question')->required()->maxLength(255)->columnSpanFull(),
                        Textarea::make('answer')->required()->columnSpanFull(),
                        TextInput::make('sort_order')->numeric()->default(0),
                        Toggle::make('is_published'),
                    ])
                    ->columns(2),
            ]);
    }
}
