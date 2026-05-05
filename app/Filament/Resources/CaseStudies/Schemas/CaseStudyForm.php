<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                        TextInput::make('client_name')->maxLength(255),
                        Select::make('client_type')
                            ->options([
                                'school' => 'School',
                                'business' => 'Business',
                                'ngo' => 'NGO',
                            ]),
                        TextInput::make('industry')->maxLength(255),
                        FileUpload::make('featured_image')->disk('public')->image()->directory('case-studies'),
                        FileUpload::make('gallery')->disk('public')->image()->multiple()->directory('case-studies/gallery'),
                        Toggle::make('is_featured'),
                        Toggle::make('is_published'),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ])
                    ->columns(2),
                Section::make('Story')
                    ->schema([
                        Textarea::make('problem')->columnSpanFull(),
                        Textarea::make('solution')->columnSpanFull(),
                        Textarea::make('deliverables')->columnSpanFull(),
                        Textarea::make('result')->columnSpanFull(),
                        Textarea::make('lesson')->columnSpanFull(),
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
