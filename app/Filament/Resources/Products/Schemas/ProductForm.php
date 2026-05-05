<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product')
                    ->schema([
                        Select::make('product_category_id')->relationship('category', 'name')->preload(),
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                        Textarea::make('short_description')->required()->columnSpanFull(),
                        RichEditor::make('description')->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Pricing and media')
                    ->schema([
                        TextInput::make('price')->required()->numeric(),
                        TextInput::make('sale_price')->numeric(),
                        TextInput::make('currency')->required()->default('USD')->maxLength(3),
                        FileUpload::make('preview_image')->disk('public')->image()->directory('products/previews'),
                        FileUpload::make('gallery')->disk('public')->image()->multiple()->directory('products/gallery'),
                        Toggle::make('is_featured'),
                        Toggle::make('is_published'),
                    ])
                    ->columns(3),
                Section::make('Files and related offers')
                    ->schema([
                        Repeater::make('files')
                            ->relationship()
                            ->schema([
                                TextInput::make('file_name')->required()->maxLength(255),
                                FileUpload::make('file_path')->disk('local')->required()->directory('products/files'),
                                TextInput::make('download_limit')->numeric(),
                            ])
                            ->columns(2),
                        TagsInput::make('included_files')
                            ->placeholder('Add included file or deliverable')
                            ->helperText('Add each included item separately, for example: HTML files, CSS files, setup guide.')
                            ->columnSpanFull(),
                        RichEditor::make('instructions')->columnSpanFull(),
                        Select::make('related_service_id')->relationship('relatedService', 'title')->preload(),
                        Select::make('related_package_id')->relationship('relatedPackage', 'title')->preload(),
                    ]),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->maxLength(255),
                        Textarea::make('seo_description')->columnSpanFull(),
                    ]),
            ]);
    }
}
