<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PackageForm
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
                        Textarea::make('best_for')->columnSpanFull(),
                        Textarea::make('outcome')->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Pricing and CTA')
                    ->schema([
                        TextInput::make('starting_price')->numeric(),
                        TextInput::make('currency')->required()->default('USD')->maxLength(3),
                        TextInput::make('pricing_label')->maxLength(255),
                        TextInput::make('timeline')->maxLength(255),
                        TextInput::make('cta_text')->maxLength(255),
                        TextInput::make('cta_url')->maxLength(255),
                        FileUpload::make('featured_image')->disk('public')->image()->directory('packages')->columnSpanFull(),
                        Toggle::make('is_featured'),
                        Toggle::make('is_published'),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ])
                    ->columns(3),
                Section::make('Items and services')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->schema([
                                TextInput::make('title')->required()->maxLength(255),
                                Textarea::make('description'),
                                TextInput::make('sort_order')->numeric()->default(0),
                            ])
                            ->columns(2),
                        Select::make('services')
                            ->relationship('services', 'title')
                            ->multiple()
                            ->preload(),
                    ]),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->maxLength(255),
                        Textarea::make('seo_description')->columnSpanFull(),
                    ]),
            ]);
    }
}
