<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                        Textarea::make('short_description')->required()->columnSpanFull(),
                        TextInput::make('icon')->maxLength(255),
                        FileUpload::make('featured_image')->disk('public')->image()->directory('services'),
                        TextInput::make('sort_order')->numeric()->default(0),
                        Toggle::make('is_featured'),
                        Toggle::make('is_published'),
                    ])
                    ->columns(2),
                Section::make('Hero and messaging')
                    ->schema([
                        TextInput::make('hero_headline')->maxLength(255)->columnSpanFull(),
                        Textarea::make('hero_subheadline')->columnSpanFull(),
                        Textarea::make('problem_statement')->columnSpanFull(),
                        Textarea::make('solution_statement')->columnSpanFull(),
                        RichEditor::make('body')->columnSpanFull(),
                    ]),
                Section::make('Deliverables')
                    ->schema([
                        Repeater::make('deliverables')
                            ->relationship()
                            ->schema([
                                TextInput::make('title')->required()->maxLength(255),
                                Textarea::make('description'),
                                TextInput::make('sort_order')->numeric()->default(0),
                            ])
                            ->columns(2),
                    ]),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->maxLength(255),
                        Textarea::make('seo_description')->columnSpanFull(),
                    ]),
            ]);
    }
}
