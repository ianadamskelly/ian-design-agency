<?php

namespace App\Filament\Resources\FreeResources\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FreeResourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Resource')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                        Select::make('resource_type')
                            ->required()
                            ->default('guide')
                            ->options([
                                'checklist' => 'Checklist',
                                'guide' => 'Guide',
                                'template' => 'Template',
                                'calendar' => 'Calendar',
                            ]),
                        Textarea::make('description')->required()->columnSpanFull(),
                        FileUpload::make('file_path')->disk('local')->directory('free-resources'),
                        FileUpload::make('preview_image')->disk('public')->image()->directory('free-resources/previews'),
                        Select::make('related_service_id')->relationship('relatedService', 'title')->preload(),
                        Select::make('related_package_id')->relationship('relatedPackage', 'title')->preload(),
                        Toggle::make('is_published'),
                    ])
                    ->columns(2),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->maxLength(255),
                        Textarea::make('seo_description')->columnSpanFull(),
                    ]),
            ]);
    }
}
